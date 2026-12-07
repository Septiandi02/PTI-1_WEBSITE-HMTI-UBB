"""Generate the revised UAT document as a Word (.docx) file."""

import re
from pathlib import Path

from docx import Document
from docx.enum.section import WD_ORIENT, WD_SECTION
from docx.enum.table import WD_ALIGN_VERTICAL, WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_TAB_ALIGNMENT
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Cm, Pt, RGBColor

BASE = Path(r"d:\laragon\www\himti")
SRC = BASE / "UAT_Peminjaman_Inventaris_HIMTI_Revisi.md"
OUT = BASE / "UAT_Peminjaman_Inventaris_HIMTI_Revisi.docx"

INK = RGBColor(0x2F, 0x3A, 0x45)
ACCENT = RGBColor(0x5D, 0x64, 0x70)
MUTED = RGBColor(0x7A, 0x85, 0x91)
HEADER_FILL = "5D6470"
ZEBRA_FILL = "F6F8FA"
LABEL_FILL = "EEF2F6"


def set_cell_shading(cell, fill):
    tc_pr = cell._tc.get_or_add_tcPr()
    shd = OxmlElement("w:shd")
    shd.set(qn("w:val"), "clear")
    shd.set(qn("w:color"), "auto")
    shd.set(qn("w:fill"), fill)
    tc_pr.append(shd)


def set_table_borders(table, color="C9D3DD", size=4):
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


def set_repeat_header(row):
    tr_pr = row._tr.get_or_add_trPr()
    header = OxmlElement("w:tblHeader")
    header.set(qn("w:val"), "true")
    tr_pr.append(header)


def add_bottom_border(paragraph, color="D9E2EC", size=6):
    p_pr = paragraph._p.get_or_add_pPr()
    p_bdr = OxmlElement("w:pBdr")
    bottom = OxmlElement("w:bottom")
    bottom.set(qn("w:val"), "single")
    bottom.set(qn("w:sz"), str(size))
    bottom.set(qn("w:space"), "4")
    bottom.set(qn("w:color"), color)
    p_bdr.append(bottom)
    p_pr.append(p_bdr)


def add_page_field(paragraph):
    run = paragraph.add_run()
    begin = OxmlElement("w:fldChar")
    begin.set(qn("w:fldCharType"), "begin")
    instr = OxmlElement("w:instrText")
    instr.set(qn("xml:space"), "preserve")
    instr.text = " PAGE "
    end = OxmlElement("w:fldChar")
    end.set(qn("w:fldCharType"), "end")
    run._r.append(begin)
    run._r.append(instr)
    run._r.append(end)


TOKEN = re.compile(r"(\*\*.+?\*\*|`.+?`)")


def add_inline(paragraph, text):
    for part in TOKEN.split(text):
        if not part:
            continue
        if part.startswith("**") and part.endswith("**") and len(part) > 4:
            run = paragraph.add_run(part[2:-2])
            run.bold = True
        elif part.startswith("`") and part.endswith("`") and len(part) > 2:
            run = paragraph.add_run(part[1:-1])
            run.font.name = "Consolas"
            run.font.size = Pt(9)
        else:
            paragraph.add_run(part)


def parse_table(lines):
    rows = []
    for line in lines:
        cells = [c.strip() for c in line.strip().strip("|").split("|")]
        if all(re.fullmatch(r":?-{3,}:?", c or "") for c in cells):
            continue
        rows.append(cells)
    return rows


def add_table(doc, rows):
    if not rows:
        return
    cols = max(len(r) for r in rows)
    header0 = rows[0][0].strip() if rows[0] else ""
    body_size = 9.5 if cols <= 4 else 9
    table = doc.add_table(rows=len(rows), cols=cols)
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.autofit = True
    set_table_borders(table)

    for r_idx, row in enumerate(rows):
        for c_idx in range(cols):
            cell = table.cell(r_idx, c_idx)
            cell.vertical_alignment = (
                WD_ALIGN_VERTICAL.CENTER if r_idx == 0 else WD_ALIGN_VERTICAL.TOP
            )
            para = cell.paragraphs[0]
            para.paragraph_format.space_after = Pt(0)
            para.paragraph_format.line_spacing = 1
            text = row[c_idx] if c_idx < len(row) else ""
            if r_idx == 0:
                run = para.add_run(text)
                run.bold = True
                run.font.size = Pt(body_size)
                run.font.color.rgb = RGBColor(0xFF, 0xFF, 0xFF)
            else:
                add_inline(para, text)
                for run in para.runs:
                    run.font.size = Pt(body_size)
                if r_idx % 2 == 0:
                    set_cell_shading(cell, ZEBRA_FILL)

    for cell in table.rows[0].cells:
        set_cell_shading(cell, HEADER_FILL)
    set_repeat_header(table.rows[0])

    widths = None
    if cols == 7:
        widths = [2.0, 1.2, 6.6, 5.8, 4.0, 1.8, 2.6]
    elif cols == 4 and header0 == "Barang":
        widths = [4.4, 2.8, 2.8, 6.2]
    elif cols == 4:
        widths = [4.4, 4.4, 3.2, 4.2]
    elif cols == 3:
        widths = [3.0, 5.2, 8.0]
    elif cols == 2:
        widths = [2.2, 14.0]

    if widths:
        table.autofit = False
        for row in table.rows:
            for idx, width in enumerate(widths):
                row.cells[idx].width = Cm(width)


def set_portrait(section):
    section.orientation = WD_ORIENT.PORTRAIT
    section.page_width, section.page_height = Cm(21.0), Cm(29.7)
    section.left_margin = section.right_margin = Cm(2.2)
    section.top_margin = Cm(2.0)
    section.bottom_margin = Cm(1.8)


def set_landscape(section):
    section.orientation = WD_ORIENT.LANDSCAPE
    section.page_width, section.page_height = Cm(29.7), Cm(21.0)
    section.left_margin = section.right_margin = Cm(1.5)
    section.top_margin = Cm(1.5)
    section.bottom_margin = Cm(1.5)


def add_running_header_footer(section):
    section.header.is_linked_to_previous = False
    section.footer.is_linked_to_previous = False

    header = section.header.paragraphs[0]
    usable_width = (
        section.page_width - section.left_margin - section.right_margin
    )
    header.paragraph_format.tab_stops.add_tab_stop(
        usable_width, WD_TAB_ALIGNMENT.RIGHT
    )
    left = header.add_run("Sistem Informasi HMTI")
    left.font.size = Pt(8)
    left.font.color.rgb = MUTED
    header.add_run("\t")
    right = header.add_run("UAT — Inventaris & Peminjaman")
    right.font.size = Pt(8)
    right.font.color.rgb = MUTED
    add_bottom_border(header, color="D9E2EC", size=4)

    footer = section.footer.paragraphs[0]
    footer.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = footer.add_run("UAT Inventaris & Peminjaman HMTI  |  Halaman ")
    run.font.size = Pt(8)
    run.font.color.rgb = MUTED
    add_page_field(footer)
    for run in footer.runs:
        run.font.size = Pt(8)
        run.font.color.rgb = MUTED


def main():
    doc = Document()
    doc.core_properties.title = "UAT Modul Inventaris & Peminjaman HMTI"
    doc.core_properties.subject = "Dokumen rencana pengujian penerimaan pengguna"
    doc.core_properties.author = "HMTI UBB"

    normal = doc.styles["Normal"]
    normal.font.name = "Calibri"
    normal.font.size = Pt(10.5)
    normal.paragraph_format.space_after = Pt(4)
    normal.paragraph_format.line_spacing = 1.15

    for name, size, before, after in (
        ("Heading 1", 14, 14, 6),
        ("Heading 2", 12, 10, 4),
    ):
        style = doc.styles[name]
        style.font.name = "Calibri"
        style.font.size = Pt(size)
        style.font.bold = True
        style.font.color.rgb = INK
        style.paragraph_format.space_before = Pt(before)
        style.paragraph_format.space_after = Pt(after)
        style.paragraph_format.keep_with_next = True

    cover = doc.sections[0]
    set_portrait(cover)

    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(110)
    run = p.add_run("USER ACCEPTANCE TEST")
    run.bold = True
    run.font.size = Pt(12)
    run.font.color.rgb = ACCENT

    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(4)
    run = p.add_run("MODUL INVENTARIS &\nPEMINJAMAN HMTI")
    run.bold = True
    run.font.size = Pt(26)
    run.font.color.rgb = INK

    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(8)
    run = p.add_run("Dokumen Rencana Pengujian Penerimaan Pengguna")
    run.font.size = Pt(12)
    run.font.color.rgb = MUTED
    add_bottom_border(p, color="5D6470", size=8)

    meta = [
        ("Sistem", "Website HMTI UBB"),
        ("Modul", "Inventaris & Peminjaman Barang"),
        ("Versi dokumen", "Revisi 1 — 20 Oktober 2026"),
        ("Status", "Not Run (rencana UAT, menunggu eksekusi calon pengguna)"),
    ]
    table = doc.add_table(rows=len(meta), cols=2)
    table.alignment = WD_TABLE_ALIGNMENT.LEFT
    table.autofit = False
    set_table_borders(table, color="E1E8EF", size=4)
    for idx, (label, value) in enumerate(meta):
        left, right = table.rows[idx].cells
        left.width = Cm(4.2)
        right.width = Cm(11.6)
        left.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
        right.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
        set_cell_shading(left, LABEL_FILL)
        lp = left.paragraphs[0]
        lp.paragraph_format.space_after = Pt(0)
        lr = lp.add_run(label)
        lr.bold = True
        lr.font.size = Pt(9.5)
        rp = right.paragraphs[0]
        rp.paragraph_format.space_after = Pt(0)
        rr = rp.add_run(value)
        rr.font.size = Pt(9.5)

    note = doc.add_paragraph()
    note.paragraph_format.space_before = Pt(22)
    nr = note.add_run(
        "Dokumen ini disusun mengikuti tahapan UAT: identifikasi kebutuhan, "
        "acceptance criteria, rencana dan skenario, eksekusi, evaluasi defect/"
        "retest, serta sign-off."
    )
    nr.font.size = Pt(9)
    nr.font.color.rgb = MUTED

    body = doc.add_section(WD_SECTION.NEW_PAGE)
    set_portrait(body)
    add_running_header_footer(body)

    lines = SRC.read_text(encoding="utf-8").splitlines()
    start = next(
        (i for i, line in enumerate(lines) if line.startswith("## 1.")), 0
    )
    lines = lines[start:]

    i = 0
    last_paragraph = None
    last_was_list = False
    while i < len(lines):
        raw = lines[i].rstrip()
        line = raw.strip()
        if not line or line == "---":
            last_paragraph = None
            last_was_list = False
            i += 1
            continue

        if line.startswith("## "):
            title = line[3:].strip()
            if title.startswith("6."):
                section = doc.add_section(WD_SECTION.NEW_PAGE)
                set_landscape(section)
                add_running_header_footer(section)
            elif title.startswith("7."):
                section = doc.add_section(WD_SECTION.NEW_PAGE)
                set_portrait(section)
                add_running_header_footer(section)
            heading = doc.add_heading(title, level=1)
            add_bottom_border(heading)
            last_paragraph = None
            last_was_list = False
            i += 1
            continue

        if line.startswith("### "):
            doc.add_heading(line[4:].strip(), level=2)
            last_paragraph = None
            last_was_list = False
            i += 1
            continue

        if line.startswith("|"):
            block = []
            while i < len(lines) and lines[i].strip().startswith("|"):
                block.append(lines[i].strip())
                i += 1
            add_table(doc, parse_table(block))
            doc.add_paragraph().paragraph_format.space_after = Pt(2)
            last_paragraph = None
            last_was_list = False
            continue

        if re.match(r"^\d+\.\s", line):
            paragraph = doc.add_paragraph(style="List Number")
            add_inline(paragraph, re.sub(r"^\d+\.\s+", "", line))
            last_paragraph = paragraph
            last_was_list = True
            i += 1
            continue

        if line.startswith("- "):
            paragraph = doc.add_paragraph(style="List Bullet")
            if raw[:1].isspace():
                paragraph.paragraph_format.left_indent = Cm(1.3)
                paragraph.paragraph_format.first_line_indent = Cm(-0.5)
            add_inline(paragraph, line[2:].strip())
            last_paragraph = paragraph
            last_was_list = True
            i += 1
            continue

        if raw[:1].isspace() and last_was_list and last_paragraph is not None:
            last_paragraph.add_run().add_break()
            add_inline(last_paragraph, line)
            i += 1
            continue

        paragraph = doc.add_paragraph()
        add_inline(paragraph, line)
        last_paragraph = paragraph
        last_was_list = False
        i += 1

    doc.save(OUT)
    print(f"OK: {OUT}")


if __name__ == "__main__":
    main()
