import pandas as pd
import os
import re
import nltk
from nltk.corpus import stopwords
from nltk.tokenize import word_tokenize
from Sastrawi.Stemmer.StemmerFactory import StemmerFactory

# 1. Download Resource NLTK
nltk.download('punkt', quiet=True)
nltk.download('punkt_tab', quiet=True)
nltk.download('stopwords', quiet=True)

print("=== 1. START PREPROCESSING DATA ===")

# 2. Baca File Data Mentah (misal: kalimantan.csv)
# Ganti nama file sesuai dengan file CSV mentah yang kamu punya
input_csv = 'kalimantan.csv' 

if not os.path.exists(input_csv):
    print(f"Error: File {input_csv} tidak ditemukan di folder!")
    exit()

df = pd.read_csv(input_csv)
print(f"Berhasil membaca {len(df)} baris data dari {input_csv}.")

# Pastikan mengambil kolom teks utama (isi_twit / full_text / review / tweet)
text_column = None
for col in ['full_text', 'isi_twit', 'tweet', 'review']:
    if col in df.columns:
        text_column = col
        break

if not text_column:
    text_column = df.columns[0] # Ambil kolom pertama jika nama kolom berbeda

print(f"Menggunakan kolom teks: '{text_column}'")

# A. CLEANING
def clean_text(text):
    text = str(text)
    text = re.sub(r'http\S+|www\S+|@\w+|#\w+', '', text)  # Hapus URL, mention, hashtag
    text = re.sub(r'[^a-zA-Z\s]', ' ', text)              # Hapus angka dan simbol
    text = re.sub(r'\s+', ' ', text).strip()              # Hapus spasi berlebih
    return text

df['Cleaned'] = df[text_column].apply(clean_text)

# B. CASE FOLDING
df['Case_Folded'] = df['Cleaned'].str.lower()

# C. NORMALISASI KATA (Membaca Kamus_Slang.tsv)
slang_dict = {}
if os.path.exists('Kamus_Slang.tsv'):
    try:
        kamus_slang_df = pd.read_csv('Kamus_Slang.tsv', sep='\t', header=None, names=['slang', 'formal'], encoding='utf-8-sig')
        slang_dict = dict(zip(kamus_slang_df['slang'].astype(str), kamus_slang_df['formal'].astype(str)))
        print("✅ Kamus Slang berhasil dimuat!")
    except Exception as e:
        print("⚠️ Gagal membaca Kamus Slang:", e)

def normalize_text(text):
    text = str(text).lower()
    return ' '.join([slang_dict.get(w, w) for w in text.split()])

df['Normalized'] = df['Case_Folded'].apply(normalize_text)

# D. TOKENISASI
df['Tokenized'] = df['Normalized'].apply(lambda x: str(word_tokenize(str(x))))

# E. STOPWORD REMOVAL (Membaca Daftar_Stopword.tsv jika ada, atau Pakai NLTK)
list_stopwords = set(stopwords.words('indonesian')) - {'tidak', 'bukan', 'belum', 'kurang', 'jangan'}

if os.path.exists('Daftar_Stopword.tsv'):
    try:
        stopword_df = pd.read_csv('Daftar_Stopword.tsv', header=None, encoding='utf-8-sig')
        custom_stopwords = set(stopword_df[0].astype(str))
        list_stopwords.update(custom_stopwords)
        print("✅ Kamus Stopword kustom berhasil dimuat!")
    except Exception as e:
        print("⚠️ Gagal membaca Daftar Stopword:", e)

def remove_stopwords(text):
    words = word_tokenize(str(text))
    return ' '.join([w for w in words if w not in list_stopwords])

df['Stopword_Removed'] = df['Normalized'].apply(remove_stopwords)

# F. STEMMING (Sastrawi)
print("Sedang memproses Stemming (Sastrawi)... Silakan tunggu sebentar.")
factory = StemmerFactory()
stemmer = factory.create_stemmer()
df['Stemmed'] = df['Stopword_Removed'].apply(lambda x: stemmer.stem(str(x)))

# 3. Simpan Hasil Preprocessing ke File CSV Siap Upload
df_final = pd.DataFrame({
    'isi_twit': df[text_column],
    'cleaned': df['Cleaned'],
    'case_folding': df['Case_Folded'],
    'normalized': df['Normalized'],
    'tokenized': df['Tokenized'],
    'stopword_removed': df['Stopword_Removed'],
    'stemmed': df['Stemmed']
})

output_file = 'Hasil_Preprocessing_Lengkap.csv'
df_final.to_csv(output_file, index=False)

print(f"\n✅ Selesai! Hasil preprocessing telah disimpan ke file: '{output_file}'")