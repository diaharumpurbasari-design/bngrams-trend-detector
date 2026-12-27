# BN-Grams & IndoBERT NER — Indonesian Trending Topic Detector

A hybrid **PHP + Python NLP Web Application** implementing the **BN-Grams (Bigram N-Grams)** method, **DF-IDFt** temporal topic ranking, **Group Average Linkage** hierarchical clustering, and **Indonesian BERT Named Entity Recognition (`cahya/bert-base-indonesian-NER`)** entity boosting to detect emerging topics from Indonesian text streams.

## Core Pipeline

1. **Data Ingestion & Time-Slotting**: Import raw CSV datasets or crawled social posts organized into temporal windows (*Time Slots*).
2. **Indonesian Text Preprocessing**: Case folding, regex cleaning, slang normalization (`Kamus_Slang.tsv`), tokenization, stopword removal, and stemming via **Sastrawi & NLTK**.
3. **Bigram Extraction & DF-IDFt Scoring**: Computes temporal Document Frequency – Inverse Document Frequency across time slots to surface trending bursts.
4. **IndoBERT NER Boosting & Clustering**: Applies a `1.5x` weight boost to bigrams containing `PER`, `LOC`, or `ORG` entities recognized by `cahya/bert-base-indonesian-NER`, then groups related bigrams with **Group Average Linkage**.

## Project Structure

- `web_app/` — PHP web interface for crawling/uploading, preprocessing, bigram extraction, and topic ranking visualization.
- `python/` — Python NLP pipeline (`script_processing.py`, `ner_cahya.py`, `bn_grams_contoh.py`, `Tugas_Deteksi.ipynb`).
- `kamus/` — Indonesian slang dictionary, stopword list, and sentiment lexicons.
- `database/` — MySQL schema (`trendingtopik.sql`).

## Setup & Installation

1. Import `database/trendingtopik.sql` into MySQL (`trendingtopik` database).
2. Install Python dependencies:
   ```bash
   pip install -r python/requirements.txt
   ```
3. Serve `web_app/` via Apache/XAMPP (`http://localhost/bngrams-trend-detector/web_app/index.php`) or PHP built-in server.

---
Developed by **Dia Harum Purbasari**
