import math
from ner_cahya import detect_ner_cahya

# ==============================================================================
# CONTOH 1: GENERATE N-GRAMS DI PYTHON (Unigram, Bigram, Trigram)
# ==============================================================================
def generate_ngrams(teks, n):
    kata = teks.lower().split()
    return [" ".join(kata[i:i+n]) for i in range(len(kata) - n + 1)]

kalimat_contoh = "Ahok modus manipulasi ktp"
print("=== CONTOH EKSTRAKSI N-GRAMS ===")
print("Teks    :", kalimat_contoh)
print("Unigram :", generate_ngrams(kalimat_contoh, 1))
print("Bigram  :", generate_ngrams(kalimat_contoh, 2))
print("Trigram :", generate_ngrams(kalimat_contoh, 3))
print()

# ==============================================================================
# CONTOH 2: DETEKSI TRENDING TOPIC METODE BN-GRAMS + NER CAHYA WIRAWAN
# ==============================================================================
dataset = [
    {"id": "T1", "slot": 1, "text": "Ahok modus manipulasi ktp"},
    {"id": "T2", "slot": 1, "text": "Ahok modus pembuatan sertifikat"},
    {"id": "T3", "slot": 1, "text": "Jokowi Natuna ratas imam bonjol"},
    {"id": "T4", "slot": 2, "text": "Jokowi rapat Natuna"},
    {"id": "T5", "slot": 2, "text": "TNI jamin keamanan Jokowi Natuna"},
]

# Deteksi Entitas Otomatis (Orang/PER, Lokasi/LOC, Organisasi/ORG) per Time Slot
# menggunakan model NER Cahya Wirawan (cahya/roberta-base-indonesian-NER)
slots = sorted(list({d["slot"] for d in dataset}))
entitas_boost_slot = {}
for s in slots:
    teks_slot = [d["text"] for d in dataset if d["slot"] == s]
    hasil_ner = detect_ner_cahya(teks_slot)
    entitas_boost_slot[s] = set(hasil_ner["boost_tokens"])
    print(f"[NER Cahya Wirawan - Slot #{s}] Model: {hasil_ner['model']} | Entitas Boost 1.5: {sorted(list(entitas_boost_slot[s]))}")
print()

def get_boost(ngram, slot):
    return 1.5 if any(k in entitas_boost_slot.get(slot, set()) for k in ngram.split()) else 1.0

# 1. Ekstraksi Bigrams per dokumen
for d in dataset:
    d["bigrams"] = generate_ngrams(d["text"], 2)

# 2. Hitung DF per Time Slot
t_total = len(slots)
df_slot = {s: {} for s in slots}

for d in dataset:
    s = d["slot"]
    for bg in set(d["bigrams"]):
        df_slot[s][bg] = df_slot[s].get(bg, 0) + 1

# 3. Perangkingan DF-IDFt pada tiap Time Slot (Tabel 5.7 PDF)
print("=== PERANGKINGAN BIGRAMS (DF-IDFt) ===")
for s in slots:
    print(f"--- Time Slot #{s} ---")
    hasil = []
    for bg, df_i in df_slot[s].items():
        sum_prev = sum(df_slot[sp].get(bg, 0) for sp in slots if sp < s)
        boost = get_boost(bg, s)
        df_idft = ((df_i + 1) / (math.log10((sum_prev / t_total) + 1) + 1)) * boost
        hasil.append((bg, df_i, sum_prev, boost, df_idft))
    hasil.sort(key=lambda x: x[4], reverse=True)
    for bg, df_i, sp, b, score in hasil:
        print(f"  {bg:<25} | df_i={df_i} | prev={sp} | boost={b} | DF-IDFt={score:.2f}")
print()

# 4. Klasterisasi Hirarki Group Average (Contoh Tabel 5.8 - 5.12 PDF)
tweet_klaster = [
    ["ahok", "modus", "manipulasi"],   # T1
    ["ahok", "modus", "sertifikat"],   # T2
    ["jokowi"],                        # T4
]
ngrams_uji = ["ahok", "modus", "manipulasi", "sertifikat", "jokowi"]

doc_sets = {
    ng: {i for i, tw in enumerate(tweet_klaster) if ng in tw}
    for ng in ngrams_uji
}

print("=== MATRIKS JARAK AWAL (D_man) ===")
n = len(ngrams_uji)
dist = [[0.0] * n for _ in range(n)]
for i in range(n):
    for j in range(n):
        if i != j:
            a = len(doc_sets[ngrams_uji[i]] & doc_sets[ngrams_uji[j]])
            b = len(doc_sets[ngrams_uji[i]])
            c = len(doc_sets[ngrams_uji[j]])
            dist[i][j] = 1.0 - (a / min(b, c))
    print(f"  {ngrams_uji[i]:<12}: {[round(x, 2) for x in dist[i]]}")

# 5. Topic Ranking Akhir (Subbab 5.3.4 PDF)
klaster_topik = {
    "K1": ["ahok", "modus", "manipulasi", "sertifikat"],
    "K2": ["jokowi"],
}
skor_klaster = {
    "K1": 4.50,  # skor tertinggi dari term "ahok modus"
    "K2": 2.54,  # skor tertinggi dari term "jokowi natuna"
}
print("\n=== TOPIC RANKING (SUBBAB 5.3.4) ===")
for rank, (k, skor) in enumerate(sorted(skor_klaster.items(), key=lambda x: x[1], reverse=True), 1):
    status = "-> TRENDING TOPIC" if rank == 1 else ""
    print(f"  Rank {rank}: {k} = {klaster_topik[k]} | Skor DF-IDFt = {skor:.2f} {status}")
