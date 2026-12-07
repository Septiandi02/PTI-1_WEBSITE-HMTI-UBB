"""Bangun dokumen UAT Website HMTI (versi penerimaan pengguna) dari lembar uji blackbox.

Sumber skenario: dokumen/Lembar Uji Blackbox - Website HMTI.docx
Keluaran      : dokumen/Lembar UAT - Website HMTI.docx
"""

from pathlib import Path

from docx import Document
from docx.enum.section import WD_ORIENT, WD_SECTION
from docx.enum.table import WD_ALIGN_VERTICAL, WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_TAB_ALIGNMENT
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Cm, Pt, RGBColor

BASE = Path(r"d:\laragon\www\himti")
SRC = BASE / "dokumen" / "Lembar Uji Blackbox - Website HMTI.docx"
OUT = BASE / "dokumen" / "Lembar UAT - Website HMTI.docx"

FONT = "Times New Roman"
INK = RGBColor(0x1F, 0x2A, 0x36)
MUTED = RGBColor(0x5A, 0x67, 0x74)
HEADER_FILL = "3E4A56"
SUB_FILL = "E8EDF2"
ZEBRA_FILL = "F7F9FB"

SCENARIO_TABLES = {
    6: (1, "HALAMAN PUBLIK"),
    7: (2, "AKUN DAN SESI"),
    8: (3, "DASHBOARD ADMIN \u2014 KONTEN WEBSITE"),
    9: (4, "LAPORAN KEUANGAN DAN ABSENSI"),
    10: (5, "INVENTARIS DAN PEMINJAMAN"),
    11: (6, "PENGAJUAN SURAT"),
    12: (7, "SUARA MAHASISWA"),
    13: (8, "DASHBOARD PENGURUS"),
    14: (9, "AKSES TERLARANG"),
    15: (10, "INTERAKSI ANTAR MODUL"),
    16: (11, "KETAHANAN"),
}

CHAPTER_INTRO = {
    1: "Bab ini menguji seluruh halaman yang dapat diakses pengunjung: beranda, profil, "
    "struktur, proker, kegiatan, pengumuman, galeri, komunitas, kontak, media partnership, "
    "dan Suara Mahasiswa.",
    2: "Bab ini menguji pendaftaran akun pengurus, penolakan data tidak valid, proses masuk "
    "untuk setiap peran, pengalihan setelah masuk, keluarnya sesi, dan pembatasan area per peran.",
    3: "Bab ini menguji modul konten pada dashboard admin beserta pengaruhnya ke halaman publik: "
    "persetujuan akun, data pengurus, program kerja, kegiatan, aktivitas, galeri, pengumuman, "
    "dan komunitas.",
    4: "Bab ini menguji laporan kas bulanan beserta dokumen bukti, sesi absensi, pengisian "
    "kehadiran, dan rekap kehadiran yang dilihat pengurus.",
    5: "Bab ini menguji data barang, aturan stok, pengajuan peminjaman oleh pengurus, "
    "pengembalian barang, dan pembatasan hak kelola untuk akun PSDM.",
    6: "Bab ini menguji pengajuan surat oleh pengurus, validasi lampiran, perubahan progres oleh "
    "admin, penolakan pengajuan, dan pembatasan unduhan dokumen.",
    7: "Bab ini menguji pengelolaan pesan aspirasi pada dashboard admin dan dashboard pengurus "
    "PSDM, termasuk perilaku pesan yang dikirim secara anonim.",
    8: "Bab ini menguji halaman yang dipakai pengurus sehari-hari: beranda, laporan kas, absensi "
    "pribadi, dan menu yang hanya tersedia untuk akun PSDM.",
    9: "Bab ini menguji pembatasan akses: alamat dashboard tanpa login, akses lintas peran, menu "
    "khusus Super Admin, dan keterbukaan berkas di folder unggahan.",
    10: "Bab ini menguji keterkaitan antarmodul: data yang dibuat admin harus muncul di halaman "
    "publik, dan perubahan di satu modul harus memperbarui angka pada dashboard.",
    11: "Bab ini menguji perilaku sistem saat klik ganda, dua tab, unggahan terputus, sesi habis, "
    "alamat di luar batas, karakter khusus, dan token keamanan yang tidak valid.",
}

ACCEPTANCE = [
    (
        "1. Halaman Publik",
        "Seluruh halaman publik terbuka tanpa pesan galat PHP; hanya konten berstatus published "
        "yang tampil; filter aktivitas, paginasi, lightbox, dan carousel pengurus bekerja; "
        "alamat atau data yang tidak ditemukan ditangani dengan pesan ramah.",
        "BB-H-PUB-01 s.d. BB-H-PUB-18",
    ),
    (
        "2. Akun dan Sesi",
        "Pendaftaran menolak data tidak valid dan menghasilkan akun berstatus pending; login "
        "setiap peran diarahkan ke dashboard yang benar; sesi berakhir setelah keluar; area peran "
        "tidak dapat dibuka oleh peran lain.",
        "BB-H-AKN-01 s.d. BB-H-AKN-10",
    ),
    (
        "3. Konten Website (Admin)",
        "Admin dapat menambah, mengubah, dan menghapus pengurus, program kerja, kegiatan, "
        "aktivitas, galeri, pengumuman, dan komunitas; validasi wajib isi menolak data tidak "
        "lengkap; setiap perubahan langsung terlihat pada halaman publik.",
        "BB-H-ADM-01 s.d. BB-H-ADM-20",
    ),
    (
        "4. Keuangan dan Absensi",
        "Satu bulan hanya memiliki satu laporan kas; dokumen bukti tersimpan dan dapat dilihat "
        "serta diunduh pengurus; kehadiran tersimpan tanpa baris ganda dan rekap pengurus sesuai "
        "isian admin.",
        "BB-H-KEU-01 s.d. BB-H-KEU-09",
    ),
    (
        "5. Inventaris dan Peminjaman",
        "Stok tersedia sama dengan total stok dikurangi unit yang dipinjam dan tidak boleh "
        "negatif; peminjaman mengurangi stok; pengembalian mengembalikan stok; akun PSDM dapat "
        "mengelola, pengurus biasa hanya melihat datanya sendiri.",
        "BB-H-BRG-01 s.d. BB-H-BRG-10",
    ),
    (
        "6. Pengajuan Surat",
        "Pengajuan pengurus tersimpan dengan status Diajukan; progres berubah sesuai tahap yang "
        "dipilih admin; status Selesai hanya dapat ditetapkan bila dokumen atau tautan tersedia; "
        "pengurus lain tidak dapat mengunduh dokumen.",
        "BB-H-SRT-01 s.d. BB-H-SRT-08",
    ),
    (
        "7. Suara Mahasiswa",
        "Pesan berstatus Baru tampil paling atas; status Baru, Dibaca, dan Selesai dapat diubah "
        "admin maupun PSDM; pesan anonim tidak menyimpan identitas pengirim; hapus hanya "
        "tersedia untuk admin.",
        "BB-H-SRA-01 s.d. BB-H-SRA-05",
    ),
    (
        "8. Dashboard Pengurus",
        "Pengurus melihat ringkasan kas, absensi pribadi, surat, dan peminjaman miliknya sendiri; "
        "menu serta kartu khusus PSDM hanya tampil untuk akun bertanda PSDM.",
        "BB-H-PGR-01 s.d. BB-H-PGR-08",
    ),
    (
        "9. Akses Terlarang",
        "Alamat dashboard tanpa login dialihkan ke halaman Masuk; menu Kelola Admin hanya untuk "
        "Super Admin; isi folder unggahan dan berkas konfigurasi tidak dapat dibaca dari browser.",
        "BB-H-AKS-01 s.d. BB-H-AKS-05",
    ),
    (
        "10. Interaksi Antar Modul",
        "Data yang dibuat admin muncul pada halaman publik; perubahan stok, progres surat, dan "
        "status pesan suara langsung memperbarui angka pada dashboard terkait tanpa membersihkan "
        "cache manual.",
        "BB-H-INT-01 s.d. BB-H-INT-06",
    ),
    (
        "11. Ketahanan",
        "Klik ganda tidak menyimpan data ganda; unggahan terputus dan sesi habis tidak merusak "
        "data; alamat maupun karakter di luar batas ditangani tanpa galat; token keamanan yang "
        "tidak valid ditolak.",
        "BB-H-RES-01 s.d. BB-H-RES-07",
    ),
]

MODULES = [
    ("Halaman publik", "Lihat tanpa masuk", "Seluruh isi website, tanpa hak mengubah"),
    ("Akun dan sesi", "Daftar dan masuk", "Sesi, pengalihan panel, seluruh modul setelah masuk"),
    (
        "Panel Admin",
        "Admin dan Super Admin",
        "Konten website, kas, absensi, inventaris, surat, suara",
    ),
    (
        "Konten website",
        "Admin",
        "Beranda, Kegiatan, Pengumuman, Galeri, Struktur, Proker, Komunitas",
    ),
    ("Keuangan dan absensi", "Admin", "Laporan Kas pengurus, rekap Absensi pengurus"),
    ("Inventaris", "Admin dan PSDM", "Stok pada Peminjaman, Peminjaman pengurus"),
    (
        "Peminjaman",
        "Pengurus (ajukan) dan PSDM (kelola)",
        "Stok Inventaris, ringkasan Beranda admin",
    ),
    (
        "Pengajuan surat",
        "Pengurus (ajukan) dan Admin (proses)",
        "Progres surat pengurus, ringkasan Beranda admin",
    ),
    ("Suara mahasiswa", "Pengunjung, Admin, dan PSDM", "Tabel suara pada dua dashboard"),
    ("Kelola Admin", "Super Admin saja", "Akun admin dan seluruh modul panel"),
]

STATUS_MEANING = [
    ("Diterima", "Seluruh hasil yang diharapkan terlihat dan tidak ada pesan galat."),
    ("Ditolak", "Ada hasil yang tidak sesuai, muncul pesan galat, atau data tidak tersimpan."),
    (
        "Terblokir",
        "Pengujian tidak dapat dilanjutkan karena prasyarat tidak tersedia atau halaman tidak "
        "dapat dibuka.",
    ),
]

FINDING_LEVEL = [
    ("Kritis", "Data hilang, akun tidak bisa masuk, atau area admin/pengurus terbuka tanpa hak."),
    ("Tinggi", "Fitur utama gagal, misalnya pengumuman tidak bisa disimpan atau stok tidak kembali."),
    ("Sedang", "Sebagian fungsi terganggu, tetapi masih ada jalan lain."),
    ("Rendah", "Tampilan tidak rapi, teks salah, atau pesan kurang jelas."),
]

INSTRUCTIONS = [
    "Kerjakan skenario secara berurutan. Jangan melompati nomor.",
    "Baca kolom Prasyarat. Pastikan semua kondisi sudah terpenuhi sebelum memulai.",
    "Jalankan kolom Langkah pengujian satu per satu. Jangan menggabungkan dua langkah.",
    "Bandingkan hasil di layar dengan kolom Hasil yang diharapkan (kriteria penerimaan).",
    "Beri centang Diterima hanya jika seluruh hasil yang diharapkan terlihat.",
    "Beri centang Ditolak jika ada satu hasil yang tidak sesuai, lalu tulis apa yang terlihat "
    "pada kolom Bukti / Catatan dan catat pada Log Temuan.",
    "Beri centang Terblokir bila prasyarat tidak tersedia, lalu tuliskan prasyarat yang kurang.",
    "Simpan tangkapan layar dengan nama sama seperti kode skenario, contoh BB-H-PUB-01.png.",
    "Untuk skenario yang ditolak, simpan dua tangkapan layar: sebelum dan sesudah tindakan.",
    "Jangan mengubah atau menghapus data milik pengurus lain. Gunakan hanya data berawalan UJI.",
    "Untuk skenario yang membutuhkan dua peran, gunakan jendela privat (incognito) agar sesi "
    "tidak bertukar.",
    "Jika halaman menampilkan galat putih atau tidak dapat dibuka, catat waktunya lalu hubungi "
    "koordinator.",
    "Setelah selesai, jangan membersihkan data sendiri. Serahkan lembar kepada koordinator.",
]


# --------------------------------------------------------------------------- #
# Helper XML
# --------------------------------------------------------------------------- #
def set_cell_shading(cell, fill):
    tc_pr = cell._tc.get_or_add_tcPr()
    shd = OxmlElement("w:shd")
    shd.set(qn("w:val"), "clear")
    shd.set(qn("w:color"), "auto")
    shd.set(qn("w:fill"), fill)
    tc_pr.append(shd)


def set_table_borders(table, color="B4C0CC", size=4):
    tbl_pr = table._tbl.tblPr
    borders = OxmlElement("w:tblBorders")
    for edge in ("top", "left", "bottom", "right", "insideH", "insideV"):
        el = OxmlElement("w:" + edge)
        el.set(qn("w:val"), "single")
        el.set(qn("w:sz"), str(size))
        el.set(qn("w:space"), "0")
        el.set(qn("w:color"), color)
        borders.append(el)
    tbl_pr.append(borders)


def set_table_margins(table, left=60, right=60, top=25, bottom=25):
    tbl_pr = table._tbl.tblPr
    mar = OxmlElement("w:tblCellMar")
    for edge, value in (("top", top), ("left", left), ("bottom", bottom), ("right", right)):
        el = OxmlElement("w:" + edge)
        el.set(qn("w:w"), str(value))
        el.set(qn("w:type"), "dxa")
        mar.append(el)
    tbl_pr.append(mar)


def set_col_widths(row, widths):
    for cell, width in zip(row.cells, widths):
        cell.width = Cm(width)


def set_table_fixed(table, total_cm):
    tbl_pr = table._tbl.tblPr
    layout = OxmlElement("w:tblLayout")
    layout.set(qn("w:type"), "fixed")
    tbl_pr.append(layout)
    width = OxmlElement("w:tblW")
    width.set(qn("w:w"), str(int(total_cm * 567)))
    width.set(qn("w:type"), "dxa")
    tbl_pr.append(width)


def set_repeat_header(row):
    tr_pr = row._tr.get_or_add_trPr()
    header = OxmlElement("w:tblHeader")
    header.set(qn("w:val"), "true")
    tr_pr.append(header)


def set_no_split(row):
    tr_pr = row._tr.get_or_add_trPr()
    el = OxmlElement("w:cantSplit")
    tr_pr.append(el)


def add_bottom_border(paragraph, color="8A97A3", size=8):
    p_pr = paragraph._p.get_or_add_pPr()
    p_bdr = OxmlElement("w:pBdr")
    bottom = OxmlElement("w:bottom")
    bottom.set(qn("w:val"), "single")
    bottom.set(qn("w:sz"), str(size))
    bottom.set(qn("w:space"), "4")
    bottom.set(qn("w:color"), color)
    p_bdr.append(bottom)
    p_pr.append(p_bdr)


def add_field(paragraph, instr_text, placeholder="1"):
    run = paragraph.add_run()
    begin = OxmlElement("w:fldChar")
    begin.set(qn("w:fldCharType"), "begin")
    instr = OxmlElement("w:instrText")
    instr.set(qn("xml:space"), "preserve")
    instr.text = instr_text
    sep = OxmlElement("w:fldChar")
    sep.set(qn("w:fldCharType"), "separate")
    text = OxmlElement("w:t")
    text.text = placeholder
    end = OxmlElement("w:fldChar")
    end.set(qn("w:fldCharType"), "end")
    for el in (begin, instr, sep, text, end):
        run._r.append(el)


# --------------------------------------------------------------------------- #
# Helper teks
# --------------------------------------------------------------------------- #
def style_run(run, size=8, bold=False, italic=False, color=None, font=FONT):
    run.font.name = font
    run.font.size = Pt(size)
    run.bold = bold
    run.italic = italic
    if color is not None:
        run.font.color.rgb = color
    r_pr = run._r.get_or_add_rPr()
    r_fonts = r_pr.find(qn("w:rFonts"))
    if r_fonts is None:
        r_fonts = OxmlElement("w:rFonts")
        r_pr.append(r_fonts)
    r_fonts.set(qn("w:ascii"), font)
    r_fonts.set(qn("w:hAnsi"), font)
    r_fonts.set(qn("w:cs"), font)
    r_fonts.set(qn("w:eastAsia"), font)


def fill_cell(cell, lines, size=8, bold=False, color=None, spacing=1.0, align=None):
    """Tulis daftar baris ke sel; baris pertama memakai paragraf yang sudah ada."""
    cell.text = ""
    for index, line in enumerate(lines):
        paragraph = cell.paragraphs[0] if index == 0 else cell.add_paragraph()
        fmt = paragraph.paragraph_format
        fmt.space_before = Pt(0)
        fmt.space_after = Pt(1)
        fmt.line_spacing = spacing
        if align is not None:
            paragraph.alignment = align
        run = paragraph.add_run(line)
        style_run(run, size=size, bold=bold, color=color)


def add_narrative(doc, text, size=12, spacing=1.5, space_after=6, bold=False,
                  italic=False, color=None, align=None):
    paragraph = doc.add_paragraph()
    fmt = paragraph.paragraph_format
    fmt.space_before = Pt(0)
    fmt.space_after = Pt(space_after)
    fmt.line_spacing = spacing
    if align is not None:
        paragraph.alignment = align
    run = paragraph.add_run(text)
    style_run(run, size=size, bold=bold, italic=italic, color=color)
    return paragraph


def add_ruled_lines(doc, count=4, spacing=1.9):
    """Garis tulis kosong (garis bawah tipis) untuk kolom catatan."""
    for _ in range(count):
        paragraph = doc.add_paragraph()
        fmt = paragraph.paragraph_format
        fmt.space_before = Pt(0)
        fmt.space_after = Pt(6)
        fmt.line_spacing = spacing
        add_bottom_border(paragraph, color="B4C0CC", size=4)


def add_heading(doc, text, level=1, page_break_before=False):
    paragraph = doc.add_paragraph()
    fmt = paragraph.paragraph_format
    if page_break_before:
        fmt.page_break_before = True
    if level == 1:
        fmt.space_before = Pt(0)
        fmt.space_after = Pt(8)
        fmt.line_spacing = 1.0
        fmt.keep_with_next = True
        run = paragraph.add_run(text)
        style_run(run, size=14, bold=True, color=INK)
        add_bottom_border(paragraph)
    else:
        fmt.space_before = Pt(10)
        fmt.space_after = Pt(4)
        fmt.line_spacing = 1.0
        fmt.keep_with_next = True
        run = paragraph.add_run(text)
        style_run(run, size=11, bold=True, color=INK)
    return paragraph


# --------------------------------------------------------------------------- #
# Pengaturan halaman
# --------------------------------------------------------------------------- #
def set_portrait(section):
    section.orientation = WD_ORIENT.PORTRAIT
    section.page_width, section.page_height = Cm(21.0), Cm(29.7)
    section.left_margin = section.right_margin = Cm(2.0)
    section.top_margin = Cm(2.0)
    section.bottom_margin = Cm(1.8)


def set_landscape(section):
    section.orientation = WD_ORIENT.LANDSCAPE
    section.page_width, section.page_height = Cm(29.7), Cm(21.0)
    section.left_margin = section.right_margin = Cm(1.5)
    section.top_margin = Cm(1.5)
    section.bottom_margin = Cm(1.2)


def add_running_header_footer(section, right_text):
    section.header.is_linked_to_previous = False
    section.footer.is_linked_to_previous = False

    header = section.header.paragraphs[0]
    header.paragraph_format.space_after = Pt(2)
    usable = section.page_width - section.left_margin - section.right_margin
    header.paragraph_format.tab_stops.add_tab_stop(usable, WD_TAB_ALIGNMENT.RIGHT)
    left = header.add_run("Lembar UAT \u2014 Website HMTI")
    style_run(left, size=8, color=MUTED)
    header.add_run("\t")
    right = header.add_run(right_text)
    style_run(right, size=8, color=MUTED)
    add_bottom_border(header, color="C3CCD6", size=4)

    footer = section.footer.paragraphs[0]
    footer.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = footer.add_run("Halaman ")
    style_run(run, size=8, color=MUTED)
    add_field(footer, " PAGE ")
    run = footer.add_run(" dari ")
    style_run(run, size=8, color=MUTED)
    add_field(footer, " NUMPAGES ", placeholder="1")
    for run in footer.runs:
        style_run(run, size=8, color=MUTED)


# --------------------------------------------------------------------------- #
# Ekstraksi skenario
# --------------------------------------------------------------------------- #
def clean_lines(paras):
    """Rapikan isi sel; gabungkan kembali sel yang terpecah satu karakter per baris."""
    raw = [p for p in paras if p.strip()]
    if not raw:
        return [""]

    texts = []
    body = []
    for text in raw:
        texts.append(text.strip())
        if text.startswith("\u2022 "):
            body.append(text[2:])
        elif text.lstrip().startswith("\u2022"):
            body.append(text.lstrip()[1:].lstrip())
        else:
            body.append(text.strip())

    single = sum(1 for item in body if len(item.strip()) <= 1)
    if len(raw) > 3 and single >= len(raw) * 0.6:
        return ["\u2022 " + "".join(body).strip()]
    return texts


def load_scenarios():
    doc = Document(SRC)
    scenarios = []
    for table_index, (chapter_no, chapter_title) in SCENARIO_TABLES.items():
        table = doc.tables[table_index]
        for row in table.rows[1:]:
            cells = [clean_lines([p.text for p in cell.paragraphs]) for cell in row.cells]
            code = cells[0][0].strip()
            if not code:
                continue
            scenarios.append(
                {
                    "bab_no": chapter_no,
                    "bab": chapter_title,
                    "kode": code,
                    "fitur": cells[1],
                    "jenis": " ".join(c.strip() for c in cells[2]).strip(),
                    "prasyarat": cells[3],
                    "langkah": cells[4],
                    "data": cells[5],
                    "harapan": cells[6],
                }
            )
    return scenarios


# --------------------------------------------------------------------------- #
# Blok dokumen
# --------------------------------------------------------------------------- #
def add_cover(doc):
    para = doc.add_paragraph()
    para.paragraph_format.space_before = Pt(90)
    para.paragraph_format.space_after = Pt(4)
    run = para.add_run("USER ACCEPTANCE TEST (UAT)")
    style_run(run, size=12, bold=True, color=MUTED)

    para = doc.add_paragraph()
    para.paragraph_format.space_after = Pt(2)
    run = para.add_run("WEBSITE HMTI")
    style_run(run, size=28, bold=True, color=INK)

    para = doc.add_paragraph()
    para.paragraph_format.space_after = Pt(10)
    run = para.add_run("Himpunan Mahasiswa Teknologi Informasi\nUniversitas Bangka Belitung")
    style_run(run, size=13, color=MUTED)

    para = doc.add_paragraph()
    para.paragraph_format.space_after = Pt(18)
    run = para.add_run(
        "Lembar penerimaan pengguna: kriteria penerimaan, lembar eksekusi 106 skenario, "
        "log temuan, dan pengesahan"
    )
    style_run(run, size=11, italic=True, color=MUTED)
    add_bottom_border(para, color="3E4A56", size=12)

    meta = [
        ("Nama dokumen", "Lembar User Acceptance Test Website HMTI"),
        ("Versi dokumen", "1.0"),
        ("Tanggal", "November 2026"),
        ("Status dokumen", "Siap dieksekusi (belum dijalankan)"),
        ("Sasaran penguji", "Dosen pembimbing dan pengurus HMTI"),
        (
            "Ruang lingkup",
            "Halaman publik sampai interaksi antar modul, 106 skenario dalam 11 bab",
        ),
        ("Alamat uji", "http://localhost/himti"),
        ("Alamat produksi", "https://hmti.ti.ubb.ac.id"),
        ("Dokumen acuan", "Lembar Uji Blackbox \u2014 Website HMTI versi 1.0"),
        ("Disusun oleh", "\u2026\u2026\u2026\u2026\u2026\u2026\u2026\u2026\u2026\u2026"),
        ("Disetujui oleh", "\u2026\u2026\u2026\u2026\u2026\u2026\u2026\u2026\u2026\u2026"),
    ]
    table = doc.add_table(rows=len(meta), cols=2)
    table.alignment = WD_TABLE_ALIGNMENT.LEFT
    table.autofit = False
    set_table_borders(table, color="C3CCD6", size=4)
    set_table_margins(table, left=100, right=100, top=50, bottom=50)
    for index, (label, value) in enumerate(meta):
        left, right = table.rows[index].cells
        left.width = Cm(4.6)
        right.width = Cm(12.4)
        left.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
        right.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
        set_cell_shading(left, SUB_FILL)
        fill_cell(left, [label], size=10, bold=True)
        fill_cell(right, [value], size=10)


def add_identity(doc):
    add_heading(doc, "IDENTITAS PENGUJI")
    add_narrative(
        doc,
        "Isi kolom berikut dengan huruf kapital. Kolom bertanda bintang (*) wajib diisi "
        "sebelum pengujian dimulai.",
        size=11,
    )
    rows = [
        ("Nama Penguji *", ""),
        ("NIM / NIDN *", ""),
        ("Email *", ""),
        ("Nomor HP *", ""),
        ("Unit / Jabatan", ""),
        ("Tanggal Pengujian *", ""),
        ("Browser dan Versi *", ""),
        ("Perangkat *", ""),
        ("Jalur Uji (A / B) *", "A. Belum punya akun        B. Sudah punya akun"),
    ]
    table = doc.add_table(rows=len(rows) + 1, cols=2)
    table.autofit = False
    set_table_fixed(table, 17.0)
    set_table_borders(table)
    set_table_margins(table, left=100, right=100, top=60, bottom=60)
    header = table.rows[0]
    set_col_widths(header, [6.5, 10.5])
    for cell, text in zip(header.cells, ("Field", "Diisi oleh penguji")):
        set_cell_shading(cell, HEADER_FILL)
        fill_cell(cell, [text], size=9, bold=True, color=RGBColor(0xFF, 0xFF, 0xFF))
    set_repeat_header(header)
    for index, (label, value) in enumerate(rows, start=1):
        cells = table.rows[index].cells
        cells[0].width = Cm(6.5)
        cells[1].width = Cm(10.5)
        set_cell_shading(cells[0], SUB_FILL)
        fill_cell(cells[0], [label], size=9, bold=True)
        fill_cell(cells[1], [value], size=9)
    add_narrative(
        doc,
        "Catatan: penguji hanya mengisi halaman ini. Data akun uji disiapkan oleh koordinator "
        "pada halaman berikut.",
        size=10,
        spacing=1.15,
        italic=True,
        color=MUTED,
    )


def add_data_readiness(doc):
    add_heading(doc, "LEMBAR KESIAPAN DATA (DIISI KOORDINATOR)")
    add_narrative(
        doc,
        "Halaman ini diisi oleh koordinator pengujian sebelum lembar diserahkan kepada penguji. "
        "Bila ada butir yang belum siap, skenario terkait akan berstatus Terblokir.",
        size=11,
    )
    rows = [
        ("Nama penguji", ""),
        ("NIM / NIDN penguji", ""),
        ("Email akun uji", ""),
        ("Nomor HP akun uji", ""),
        ("Jalur uji", "\u2610 A. Belum punya akun        \u2610 B. Sudah punya akun"),
        ("Akun Super Admin sudah disiapkan", "\u2610 Ya        \u2610 Tidak"),
        ("Akun Admin sudah disiapkan", "\u2610 Ya        \u2610 Tidak"),
        ("Akun Pengurus sudah disiapkan", "\u2610 Ya        \u2610 Tidak"),
        ("Akun Pengurus bertanda PSDM sudah disiapkan", "\u2610 Ya        \u2610 Tidak"),
        ("Akun pendaftar berstatus pending tersedia", "\u2610 Ya        \u2610 Tidak"),
        ("Data contoh (pengumuman, kegiatan, proker, galeri)", "\u2610 Ya        \u2610 Tidak"),
        ("Barang inventaris dengan stok tersedia lebih dari 1", "\u2610 Ya        \u2610 Tidak"),
        ("Sesi absensi dan laporan kas bulanan tersedia", "\u2610 Ya        \u2610 Tidak"),
        ("Satu pengajuan surat dari pengurus tersedia", "\u2610 Ya        \u2610 Tidak"),
        ("Satu pesan Suara Mahasiswa berstatus Baru", "\u2610 Ya        \u2610 Tidak"),
        ("Sandi sementara sudah disiapkan", "\u2610 Ya        \u2610 Tidak"),
        ("Disetujui oleh koordinator", ""),
        ("Tanggal persetujuan", ""),
    ]
    table = doc.add_table(rows=len(rows) + 1, cols=2)
    table.autofit = False
    set_table_fixed(table, 17.0)
    set_table_borders(table)
    set_table_margins(table, left=100, right=100, top=60, bottom=60)
    header = table.rows[0]
    set_col_widths(header, [7.6, 9.4])
    for cell, text in zip(header.cells, ("Data", "Isi")):
        set_cell_shading(cell, HEADER_FILL)
        fill_cell(cell, [text], size=9, bold=True, color=RGBColor(0xFF, 0xFF, 0xFF))
    set_repeat_header(header)
    for index, (label, value) in enumerate(rows, start=1):
        cells = table.rows[index].cells
        cells[0].width = Cm(7.6)
        cells[1].width = Cm(9.4)
        set_cell_shading(cells[0], SUB_FILL)
        fill_cell(cells[0], [label], size=9, bold=True)
        fill_cell(cells[1], [value], size=9)
    add_narrative(doc, "Catatan koordinator", size=11, bold=True)
    add_ruled_lines(doc, count=3)


def add_instructions(doc):
    add_heading(doc, "PETUNJUK UMUM")
    add_narrative(doc, "Baca petunjuk ini sebelum mengerjakan satu skenario pun.", size=11)
    for index, text in enumerate(INSTRUCTIONS, start=1):
        paragraph = doc.add_paragraph()
        fmt = paragraph.paragraph_format
        fmt.left_indent = Cm(0.85)
        fmt.first_line_indent = Cm(-0.85)
        fmt.space_before = Pt(0)
        fmt.space_after = Pt(3)
        fmt.line_spacing = 1.15
        run = paragraph.add_run(f"{index}.\t")
        style_run(run, size=11)
        run = paragraph.add_run(text)
        style_run(run, size=11)

    add_heading(doc, "Arti Status", level=2)
    add_simple_table(
        doc,
        ("Status", "Arti"),
        [(status, meaning) for status, meaning in STATUS_MEANING],
        widths=[3.6, 13.4],
    )

    add_heading(doc, "Tingkat Temuan", level=2)
    add_simple_table(
        doc,
        ("Tingkat", "Contoh"),
        FINDING_LEVEL,
        widths=[3.6, 13.4],
    )

    add_heading(doc, "Cara Menulis Bukti", level=2)
    for text in (
        "Nama berkas: kode skenario + keterangan. Contoh: BB-H-ADM-09_ditolak.png. "
        "Simpan pada folder tanggal pengujian.",
        "Sertakan waktu kejadian pada kolom Bukti / Catatan, misalnya: 10 Nov 2026, 10.15 WIB.",
        "Ketentuan format: teks naratif Times New Roman 12 pt dengan spasi 1,5; isi tabel "
        "Times New Roman 8 pt dengan spasi 1,0; kertas A4 landscape; tabel selebar halaman.",
    ):
        add_narrative(doc, text, size=11, spacing=1.15, space_after=4)


def add_simple_table(doc, header, rows, widths, size=9, zebra=True):
    table = doc.add_table(rows=len(rows) + 1, cols=len(header))
    table.autofit = False
    set_table_fixed(table, sum(widths))
    set_table_borders(table)
    set_table_margins(table, left=90, right=90, top=50, bottom=50)
    head = table.rows[0]
    for cell, text in zip(head.cells, header):
        set_cell_shading(cell, HEADER_FILL)
        cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
        fill_cell(cell, [text], size=size, bold=True, color=RGBColor(0xFF, 0xFF, 0xFF))
    set_repeat_header(head)
    for index, values in enumerate(rows, start=1):
        row = table.rows[index]
        set_no_split(row)
        for col, text in enumerate(values):
            cell = row.cells[col]
            cell.width = Cm(widths[col])
            if zebra and index % 2 == 0:
                set_cell_shading(cell, ZEBRA_FILL)
            fill_cell(cell, [text], size=size)
    for cell, width in zip(head.cells, widths):
        cell.width = Cm(width)
    return table


def add_acceptance_criteria(doc):
    add_heading(doc, "KRITERIA PENERIMAAN PER MODUL")
    add_narrative(
        doc,
        "Modul dinyatakan diterima bila seluruh kriteria pada barisnya terpenuhi. Satu kriteria "
        "yang tidak terpenuhi membuat modul berstatus Ditolak sampai temuan diperbaiki dan diuji "
        "ulang.",
        size=11,
    )
    add_simple_table(
        doc,
        ("Modul", "Kriteria penerimaan", "Skenario acuan"),
        ACCEPTANCE,
        widths=[4.6, 16.8, 5.3],
        size=8,
    )

    add_heading(doc, "Kriteria Kelulusan UAT", level=2)
    add_narrative(
        doc,
        "Kriteria berikut disepakati bersama sebelum eksekusi. Bila disepakati lain, tuliskan "
        "perubahan pada Catatan Umum dan mintakan paraf koordinator.",
        size=9,
        spacing=1.15,
        color=MUTED,
    )
    criteria = [
        "Tidak ada skenario bersifat Kritis maupun Tinggi yang berstatus Ditolak atau Terblokir.",
        "Seluruh skenario pada Bab 9 (Akses Terlarang) berstatus Diterima.",
        "Sekurang-kurangnya 95% dari 106 skenario berstatus Diterima.",
        "Seluruh temuan tingkat Kritis dan Tinggi sudah diperbaiki, diuji ulang, dan ditutup.",
        "Log temuan sudah ditandatangani koordinator dan tidak ada temuan berstatus terbuka.",
    ]
    for text in criteria:
        paragraph = doc.add_paragraph()
        fmt = paragraph.paragraph_format
        fmt.left_indent = Cm(0.65)
        fmt.first_line_indent = Cm(-0.65)
        fmt.space_after = Pt(2)
        fmt.line_spacing = 1.05
        run = paragraph.add_run("\u2610\t")
        style_run(run, size=10)
        run = paragraph.add_run(text)
        style_run(run, size=10)

    add_narrative(
        doc,
        "Catatan: modul dinyatakan diterima bila seluruh kriteria pada barisnya terpenuhi.",
        size=9,
        spacing=1.15,
        color=MUTED,
    )


def add_module_list(doc, page_break_before=False):
    add_heading(doc, "DAFTAR MODUL DAN HAK AKSES", page_break_before=page_break_before)
    add_simple_table(
        doc,
        ("Modul", "Hak akses", "Dampak ke modul lain"),
        MODULES,
        widths=[4.8, 7.3, 14.5],
        size=8,
    )
    add_narrative(
        doc,
        "Urutan pengujian yang disarankan: Bab 1 halaman publik, Bab 2 akun dan sesi, Bab 3 "
        "sampai 8 modul, Bab 9 akses terlarang, Bab 10 interaksi, Bab 11 ketahanan.",
        size=9,
        spacing=1.15,
        color=MUTED,
    )
    add_narrative(
        doc,
        "Catatan: beberapa tautan pada website masih berupa penampung sementara (ikon media "
        "sosial di footer, tautan Instagram pada halaman Kontak, tombol SOP dan Ajukan pada "
        "halaman Media Partnership, serta nomor WhatsApp contoh). Bila penguji menemukan tautan "
        "yang tidak membuka apa pun, catat pada kolom Bukti / Catatan dan tambahkan pada Log "
        "Temuan dengan tingkat Rendah.",
        size=9,
        spacing=1.15,
        color=MUTED,
    )


def add_scenario_table(doc, scenarios):
    header = (
        "Kode",
        "Modul / Aktor",
        "Jenis",
        "Prasyarat",
        "Langkah pengujian",
        "Data uji",
        "Hasil yang diharapkan",
        "Status",
        "Bukti / Catatan",
    )
    widths = [2.15, 2.85, 1.35, 3.95, 5.35, 2.25, 4.7, 1.6, 2.5]

    table = doc.add_table(rows=len(scenarios) + 1, cols=len(header))
    table.autofit = False
    set_table_fixed(table, sum(widths))
    set_table_borders(table, color="B4C0CC", size=4)
    set_table_margins(table, left=55, right=55, top=28, bottom=28)

    head = table.rows[0]
    for cell, text in zip(head.cells, header):
        set_cell_shading(cell, HEADER_FILL)
        cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
        fill_cell(
            cell,
            [text],
            size=7.5,
            bold=True,
            color=RGBColor(0xFF, 0xFF, 0xFF),
            align=WD_ALIGN_PARAGRAPH.CENTER,
        )
    set_repeat_header(head)
    for cell, width in zip(head.cells, widths):
        cell.width = Cm(width)
    set_no_split(head)

    for index, scenario in enumerate(scenarios, start=1):
        row = table.rows[index]
        set_no_split(row)
        cells = row.cells
        for cell, width in zip(cells, widths):
            cell.width = Cm(width)
            cell.vertical_alignment = WD_ALIGN_VERTICAL.TOP

        fill_cell(cells[0], [scenario["kode"]], size=7.5, bold=True)

        fitur = scenario["fitur"]
        if len(fitur) > 1:
            fill_cell(cells[1], [fitur[0]], size=7.5)
            for extra in fitur[1:]:
                paragraph = cells[1].add_paragraph()
                paragraph.paragraph_format.space_before = Pt(0)
                paragraph.paragraph_format.space_after = Pt(0)
                paragraph.paragraph_format.line_spacing = 1.0
                run = paragraph.add_run(extra)
                style_run(run, size=7, italic=True, color=MUTED)
        else:
            fill_cell(cells[1], [fitur[0] if fitur else ""], size=7.5)

        fill_cell(cells[2], [scenario["jenis"]], size=7.5, align=WD_ALIGN_PARAGRAPH.CENTER)
        fill_cell(cells[3], scenario["prasyarat"], size=7.5)
        fill_cell(cells[4], scenario["langkah"], size=7.5)
        fill_cell(cells[5], scenario["data"], size=7.5)
        fill_cell(cells[6], scenario["harapan"], size=7.5)
        fill_cell(
            cells[7],
            ["\u2610 Diterima", "\u2610 Ditolak", "\u2610 Terblokir"],
            size=7,
        )
        fill_cell(cells[8], [""], size=7.5)

        if index % 2 == 0:
            for cell in cells:
                set_cell_shading(cell, ZEBRA_FILL)
    return table


def add_chapters(doc, scenarios):
    by_chapter = {}
    for scenario in scenarios:
        by_chapter.setdefault(scenario["bab_no"], []).append(scenario)

    for chapter_no in sorted(by_chapter):
        items = by_chapter[chapter_no]
        title = items[0]["bab"]

        para = doc.add_paragraph()
        para.paragraph_format.space_after = Pt(0)
        para.paragraph_format.line_spacing = 1.0
        para.paragraph_format.page_break_before = True
        run = para.add_run(f"BAB {chapter_no}")
        style_run(run, size=9, bold=True, color=MUTED)

        add_heading(doc, title)

        add_narrative(doc, CHAPTER_INTRO[chapter_no], size=10, spacing=1.15, space_after=6)

        criteria = next((row for row in ACCEPTANCE if row[0].startswith(f"{chapter_no}.")), None)
        if criteria:
            paragraph = doc.add_paragraph()
            fmt = paragraph.paragraph_format
            fmt.space_before = Pt(0)
            fmt.space_after = Pt(6)
            fmt.line_spacing = 1.1
            run = paragraph.add_run("Kriteria penerimaan bab: ")
            style_run(run, size=9, bold=True, color=INK)
            run = paragraph.add_run(criteria[1])
            style_run(run, size=9)

        paragraph = doc.add_paragraph()
        paragraph.paragraph_format.space_before = Pt(0)
        paragraph.paragraph_format.space_after = Pt(4)
        run = paragraph.add_run(f"{len(items)} skenario \u00b7 kode {items[0]['kode']} s.d. {items[-1]['kode']}")
        style_run(run, size=8, italic=True, color=MUTED)
        paragraph.paragraph_format.keep_with_next = True

        add_scenario_table(doc, items)


def add_finding_log(doc):
    add_heading(doc, "LOG TEMUAN UAT", page_break_before=True)
    add_narrative(
        doc,
        "Catat setiap skenario berstatus Ditolak atau Terblokir pada tabel berikut. Satu temuan "
        "satu baris. Nomor temuan dipakai saat menguji ulang dan pada rekap hasil.",
        size=10,
        spacing=1.15,
    )
    header = (
        "No",
        "Kode skenario",
        "Waktu temuan",
        "Tingkat",
        "Uraian temuan",
        "Perbaikan yang diharapkan",
        "Status temuan",
        "Verifikator",
    )
    widths = [1.0, 2.6, 2.4, 1.6, 6.6, 5.5, 3.0, 3.9]
    rows = 12
    table = doc.add_table(rows=rows + 1, cols=len(header))
    table.autofit = False
    set_table_fixed(table, sum(widths))
    set_table_borders(table)
    set_table_margins(table, left=55, right=55, top=28, bottom=28)
    head = table.rows[0]
    for cell, text, width in zip(head.cells, header, widths):
        cell.width = Cm(width)
        set_cell_shading(cell, HEADER_FILL)
        cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
        fill_cell(
            cell,
            [text],
            size=7.5,
            bold=True,
            color=RGBColor(0xFF, 0xFF, 0xFF),
            align=WD_ALIGN_PARAGRAPH.CENTER,
        )
    set_repeat_header(head)
    for index in range(1, rows + 1):
        row = table.rows[index]
        set_no_split(row)
        for cell, width in zip(row.cells, widths):
            cell.width = Cm(width)
            cell.vertical_alignment = WD_ALIGN_VERTICAL.TOP
            fill_cell(cell, [""], size=7.5)
        fill_cell(row.cells[0], [str(index)], size=7.5, align=WD_ALIGN_PARAGRAPH.CENTER)
        fill_cell(
            row.cells[6],
            ["\u2610 Baru", "\u2610 Diperbaiki", "\u2610 Diterima ulang"],
            size=7,
        )
        if index % 2 == 0:
            for cell in row.cells:
                set_cell_shading(cell, ZEBRA_FILL)

    add_narrative(
        doc,
        "Temuan dianggap ditutup hanya bila perbaikan sudah diverifikasi pada lingkungan uji "
        "yang sama dan skenario terkait berstatus Diterima.",
        size=9,
        italic=True,
        color=MUTED,
    )


def add_recap(doc, scenarios):
    add_heading(doc, "REKAP HASIL PENGUJIAN UAT", page_break_before=True)
    add_narrative(
        doc,
        "Isi jumlah skenario per bab setelah pengujian selesai. Jumlah pada kolom Diterima, "
        "Ditolak, dan Terblokir harus sama dengan jumlah skenario bab tersebut.",
        size=10,
        spacing=1.15,
    )
    counts = {}
    for scenario in scenarios:
        counts[scenario["bab_no"]] = counts.get(scenario["bab_no"], 0) + 1
    titles = {}
    for scenario in scenarios:
        titles[scenario["bab_no"]] = scenario["bab"]

    ordered = sorted(titles)
    table = doc.add_table(rows=len(ordered) + 2, cols=6)
    table.autofit = False
    set_table_borders(table)
    set_table_margins(table, left=90, right=90, top=50, bottom=50)
    header = ("No", "Bab", "Jumlah skenario", "Diterima", "Ditolak", "Terblokir")
    widths = [1.4, 12.0, 3.6, 3.2, 3.2, 3.3]
    set_table_fixed(table, sum(widths))
    head = table.rows[0]
    for cell, text, width in zip(head.cells, header, widths):
        cell.width = Cm(width)
        set_cell_shading(cell, HEADER_FILL)
        fill_cell(
            cell,
            [text],
            size=9,
            bold=True,
            color=RGBColor(0xFF, 0xFF, 0xFF),
            align=WD_ALIGN_PARAGRAPH.CENTER,
        )
    set_repeat_header(head)

    total = 0
    for index, chapter_no in enumerate(ordered, start=1):
        row = table.rows[index]
        set_no_split(row)
        values = (
            str(chapter_no),
            titles[chapter_no],
            str(counts[chapter_no]),
            "",
            "",
            "",
        )
        total += counts[chapter_no]
        for col, (text, width) in enumerate(zip(values, widths)):
            cell = row.cells[col]
            cell.width = Cm(width)
            fill_cell(
                cell,
                [text],
                size=9,
                align=None if col == 1 else WD_ALIGN_PARAGRAPH.CENTER,
            )
            if index % 2 == 0:
                set_cell_shading(cell, ZEBRA_FILL)

    total_row = table.rows[len(ordered) + 1]
    set_no_split(total_row)
    values = ("", "Jumlah", str(total), "", "", "")
    for col, (text, width) in enumerate(zip(values, widths)):
        cell = total_row.cells[col]
        cell.width = Cm(width)
        set_cell_shading(cell, SUB_FILL)
        bold = True
        fill_cell(
            cell,
            [text],
            size=9,
            bold=bold,
            align=None if col == 1 else WD_ALIGN_PARAGRAPH.CENTER,
        )

    add_heading(doc, "Kesimpulan", level=2)
    conclusions = [
        "Seluruh skenario Diterima. Website HMTI dinyatakan lulus UAT.",
        "Ada skenario Ditolak. Jumlah: ................... Modul terkait: ..........................",
        "Ada skenario Terblokir. Jumlah: ................... Prasyarat yang belum siap: "
        "................................",
        "Pengujian dihentikan karena hambatan. Alasan: ....................................",
    ]
    for text in conclusions:
        paragraph = doc.add_paragraph()
        fmt = paragraph.paragraph_format
        fmt.left_indent = Cm(0.65)
        fmt.first_line_indent = Cm(-0.65)
        fmt.space_after = Pt(2)
        fmt.line_spacing = 1.05
        run = paragraph.add_run("\u2610\t")
        style_run(run, size=10)
        run = paragraph.add_run(text)
        style_run(run, size=10)

    add_heading(doc, "Catatan Umum", level=2)
    add_ruled_lines(doc, count=2)


def add_signoff(doc):
    add_heading(doc, "LEMBAR PENGESAHAN", page_break_before=True)
    add_narrative(
        doc,
        "Dengan menandatangani lembar ini, penguji menyatakan bahwa pengujian telah "
        "dilaksanakan sesuai lembar UAT, hasilnya dicatat dengan benar, dan koordinator "
        "menyatakan seluruh temuan sudah ditindaklanjuti.",
        size=10,
        spacing=1.15,
    )
    table = doc.add_table(rows=1, cols=3)
    table.autofit = False
    set_table_borders(table, color="FFFFFF", size=0)
    blocks = [
        ("Penguji,", "Nama: ____________________", "NIM/NIDN: ________________", "Tanggal: _________________"),
        (
            "Koordinator Pengujian,",
            "Nama: ____________________",
            "Jabatan: _________________",
            "Tanggal: _________________",
        ),
        (
            "Penanggung Jawab,",
            "Nama: ____________________",
            "Jabatan: _________________",
            "Tanggal: _________________",
        ),
    ]
    widths = [8.9, 8.9, 8.9]
    set_table_fixed(table, sum(widths))
    for cell, width, block in zip(table.rows[0].cells, widths, blocks):
        cell.width = Cm(width)
        cell.vertical_alignment = WD_ALIGN_VERTICAL.TOP
        lines = [block[0]]
        lines.extend([""] * 4)
        lines.extend(block[1:])
        fill_cell(cell, lines, size=10, spacing=1.3)

    add_narrative(
        doc,
        "Lembar ini disimpan bersama Log Temuan UAT dan folder bukti tangkapan layar pada "
        "folder tanggal pengujian.",
        size=9,
        italic=True,
        color=MUTED,
    )


# --------------------------------------------------------------------------- #
def main():
    scenarios = load_scenarios()
    if len(scenarios) != 106:
        raise SystemExit(f"Jumlah skenario tidak sesuai: {len(scenarios)}")

    doc = Document()

    normal = doc.styles["Normal"]
    normal.font.name = FONT
    normal.font.size = Pt(11)
    normal.paragraph_format.space_after = Pt(4)
    normal.paragraph_format.line_spacing = 1.15
    r_pr = normal.element.get_or_add_rPr()
    r_fonts = r_pr.find(qn("w:rFonts"))
    if r_fonts is None:
        r_fonts = OxmlElement("w:rFonts")
        r_pr.append(r_fonts)
    r_fonts.set(qn("w:ascii"), FONT)
    r_fonts.set(qn("w:hAnsi"), FONT)
    r_fonts.set(qn("w:cs"), FONT)
    r_fonts.set(qn("w:eastAsia"), FONT)

    cover = doc.sections[0]
    set_portrait(cover)
    add_running_header_footer(cover, "Dokumen UAT \u2014 v1.0")

    add_cover(doc)
    doc.add_page_break()
    add_identity(doc)
    doc.add_page_break()
    add_data_readiness(doc)
    doc.add_page_break()
    add_instructions(doc)

    body = doc.add_section(WD_SECTION.NEW_PAGE)
    set_landscape(body)
    add_running_header_footer(body, "106 skenario dalam 11 bab")

    add_acceptance_criteria(doc)
    add_module_list(doc, page_break_before=True)
    add_chapters(doc, scenarios)
    add_finding_log(doc)
    add_recap(doc, scenarios)
    add_signoff(doc)

    doc.core_properties.title = "Lembar UAT Website HMTI"
    doc.core_properties.subject = "User Acceptance Test Website HMTI"
    doc.core_properties.author = "HMTI UBB"
    doc.core_properties.comments = (
        "Versi UAT dari Lembar Uji Blackbox Website HMTI v1.0 (106 skenario)."
    )

    doc.save(OUT)
    print(f"OK: {OUT}")
    print(f"skenario: {len(scenarios)}")


if __name__ == "__main__":
    main()
