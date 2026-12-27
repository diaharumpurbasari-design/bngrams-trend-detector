import argparse
import json
import os
import re
import sys

# ==============================================================================
# MODUL NER (NAMED ENTITY RECOGNITION) - MODEL CAHYA WIRAWAN
# Model utama : cahya/bert-base-indonesian-NER
# Model cadangan: cahya/roberta-base-indonesian-NER
# Kategori entitas yang di-boost (1.5): Orang (PER), Lokasi (LOC/GPE), Organisasi (ORG/NOR)
# ==============================================================================

TARGET_LABELS = {"PER", "LOC", "GPE", "ORG", "NOR"}

# Kamus cadangan (fallback) jika library transformers/torch belum terinstal di lingkungan lokal
FALLBACK_ENTITIES = {
    "PER": {
        "ahok", "jokowi", "joko", "widodo", "basuki", "tjahaja", "purnama",
        "prabowo", "subianto", "gibran", "anies", "baswedan", "ganjar", "pranowo",
        "mahfud", "sri", "mulyani", "erick", "thohir", "luhut", "ridwan", "kamil",
        "heru", "budi", "jonan", "ignasius", "budi", "karya", "sumadi"
    },
    "LOC": {
        "natuna", "jakarta", "bogor", "depok", "tangerang", "bekasi", "jabodetabek",
        "manggarai", "slipi", "jorr", "sudirman", "thamrin", "tanah", "abang",
        "bandung", "surabaya", "medan", "makassar", "semarang", "yogyakarta", "bali",
        "papua", "kalimantan", "sumatera", "sulawesi", "jawa", "indonesia", "riau",
        "cakung", "bekasi", "cikarang", "serpong", "bintaro", "kuningan", "senayan",
        "gambir", "senen", "jatinegara", "kota", "dukuh", "atas", "harmoni", "blok"
    },
    "ORG": {
        "tni", "polri", "krl", "commuter", "commuterline", "kai", "kereta", "api",
        "transjakarta", "tj", "mrt", "lrt", "pemprov", "dki", "kemenhub", "kementerian",
        "pemerintah", "dpr", "dprd", "kpk", "bmkg", "bnpb", "pertamina", "pln",
        "telkom", "garuda", "damri", "gojek", "grab", "dishub", "bptj", "who", "pbb"
    }
}


def extract_entities_transformers(texts, model_name="cahya/bert-base-indonesian-NER"):
    from transformers import AutoTokenizer, AutoModelForTokenClassification, pipeline

    try:
        tokenizer = AutoTokenizer.from_pretrained(model_name)
        model = AutoModelForTokenClassification.from_pretrained(model_name)
    except Exception:
        fallback_model = "cahya/roberta-base-indonesian-NER"
        tokenizer = AutoTokenizer.from_pretrained(fallback_model)
        model = AutoModelForTokenClassification.from_pretrained(fallback_model)
        model_name = fallback_model

    ner_pipe = pipeline(
        "ner",
        model=model,
        tokenizer=tokenizer,
        aggregation_strategy="simple"
    )

    entities_by_type = {"PER": set(), "LOC": set(), "ORG": set()}
    boost_tokens = set()

    for text in texts:
        clean_text = re.sub(r"http\S+|www\S+|https\S+", " ", str(text))
        clean_text = re.sub(r"\s+", " ", clean_text).strip()
        if not clean_text:
            continue

        # Model Cahya Wirawan bekerja optimal dengan kapitalisasi alami maupun huruf kecil
        results = ner_pipe(clean_text[:512])
        for item in results:
            label = str(item.get("entity_group", item.get("entity", ""))).upper()
            label = re.sub(r"^[BI]-", "", label)
            word_span = str(item.get("word", "")).strip()
            word_span_clean = re.sub(r"[^a-zA-Z0-9\s]", " ", word_span).lower().strip()

            if label in TARGET_LABELS and word_span_clean:
                norm_cat = "PER" if label == "PER" else ("LOC" if label in {"LOC", "GPE"} else "ORG")
                entities_by_type[norm_cat].add(word_span_clean)
                for tok in word_span_clean.split():
                    if len(tok) >= 2:
                        boost_tokens.add(tok)

    return {
        "engine": "transformers",
        "model": model_name,
        "entities": {k: sorted(list(v)) for k, v in entities_by_type.items()},
        "boost_tokens": sorted(list(boost_tokens))
    }


def extract_entities_fallback(texts):
    entities_by_type = {"PER": set(), "LOC": set(), "ORG": set()}
    boost_tokens = set()

    per_triggers = {"pak", "bu", "bapak", "ibu", "presiden", "gubernur", "menteri", "wagub", "walikota", "bupati"}
    loc_triggers = {"di", "ke", "dari", "stasiun", "halte", "tol", "jalan", "jl", "wilayah", "kota", "kabupaten", "provinsi"}
    org_triggers = {"pt", "cv", "kementerian", "kemen", "pemprov", "pemkot", "dinas", "badan", "lembaga", "komisi"}

    for text in texts:
        clean_text = re.sub(r"http\S+|www\S+|https\S+", " ", str(text))
        clean_text = re.sub(r"[^a-zA-Z0-9\s]", " ", clean_text)
        tokens = [t.lower() for t in clean_text.split() if t.strip()]

        for i, tok in enumerate(tokens):
            for cat, vocab in FALLBACK_ENTITIES.items():
                if tok in vocab:
                    entities_by_type[cat].add(tok)
                    boost_tokens.add(tok)

            if i > 0 and len(tok) >= 3:
                prev_tok = tokens[i - 1]
                if prev_tok in per_triggers:
                    entities_by_type["PER"].add(tok)
                    boost_tokens.add(tok)
                elif prev_tok in loc_triggers:
                    entities_by_type["LOC"].add(tok)
                    boost_tokens.add(tok)
                elif prev_tok in org_triggers:
                    entities_by_type["ORG"].add(tok)
                    boost_tokens.add(tok)

    return {
        "engine": "fallback_gazetteer",
        "model": "cahya/bert-base-indonesian-NER (offline-fallback)",
        "entities": {k: sorted(list(v)) for k, v in entities_by_type.items()},
        "boost_tokens": sorted(list(boost_tokens))
    }


def detect_ner_cahya(texts, model_name="cahya/bert-base-indonesian-NER"):
    try:
        return extract_entities_transformers(texts, model_name=model_name)
    except Exception:
        return extract_entities_fallback(texts)


def main():
    parser = argparse.ArgumentParser(description="NER Cahya Wirawan untuk Deteksi Entitas Boost 1.5")
    parser.add_argument("--input", type=str, help="Path ke file JSON berisi daftar teks")
    parser.add_argument("--output", type=str, help="Path ke file JSON output hasil NER")
    parser.add_argument("--model", type=str, default="cahya/bert-base-indonesian-NER", help="Nama model HuggingFace Cahya Wirawan")
    args = parser.parse_args()

    if args.input and os.path.exists(args.input):
        with open(args.input, "r", encoding="utf-8") as f:
            payload = json.load(f)
    else:
        raw = sys.stdin.read().strip()
        payload = json.loads(raw) if raw else {"texts": []}

    texts = payload.get("texts", []) if isinstance(payload, dict) else payload
    result = detect_ner_cahya(texts, model_name=args.model)

    if args.output:
        with open(args.output, "w", encoding="utf-8") as f:
            json.dump(result, f, ensure_ascii=False, indent=2)
    else:
        print(json.dumps(result, ensure_ascii=False))


if __name__ == "__main__":
    main()
