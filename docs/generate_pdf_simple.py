#!/usr/bin/env python3
"""Generador simple de PDF sin dependencias externas.
Lee 'entrega.md' y genera 'entrega.pdf' con texto plano (una página).
NOTA: Es una solución mínima para entregar un PDF de evidencia; no reemplaza un render profesional.
"""
import os
import textwrap

HERE = os.path.dirname(__file__)
MD = os.path.join(HERE, 'entrega.md')
OUT = os.path.join(HERE, 'entrega.pdf')

def read_md():
    if not os.path.exists(MD):
        return 'Documento de entrega no encontrado.'
    with open(MD, 'r', encoding='utf-8') as f:
        return f.read()

def make_pdf(text):
    # Very small PDF: one page, Helvetica, place lines from top down
    lines = []
    for paragraph in text.split('\n\n'):
        paragraph = paragraph.strip()
        if not paragraph:
            lines.append('')
            continue
        wrapped = textwrap.wrap(paragraph, width=90)
        lines.extend(wrapped)
        lines.append('')

    header = b"%PDF-1.4\n%\xe2\xe3\xcf\xd3\n"
    objects = []

    # Contents stream build
    content_lines = ['BT /F1 12 Tf 40 750 Td (Proyecto Integrador - CBTIS 258) Tj T*']
    y = 730
    for l in lines[:60]:
        # escape parentheses
        esc = l.replace('(', '\\(').replace(')', '\\)')
        content_lines.append('({}) Tj T*'.format(esc))

    content_stream = 'BT /F1 12 Tf 40 760 Td ' + ' '.join(content_lines) + ' ET'
    content_bytes = content_stream.encode('latin-1', errors='replace')

    # objects: 1 catalog, 2 pages, 3 page, 4 contents, 5 font
    obj1 = b"1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n"
    obj2 = b"2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n"
    obj3 = b"3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n"
    obj4 = b"4 0 obj\n<< /Length %d >>\nstream\n%s\nendstream\nendobj\n" % (len(content_bytes), content_bytes)
    obj5 = b"5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n"

    body = obj1 + obj2 + obj3 + obj4 + obj5

    # compute xref
    xref_offset = len(header)
    offsets = []
    for part in [obj1, obj2, obj3, obj4, obj5]:
        offsets.append(xref_offset)
        xref_offset += len(part)

    xref = b"xref\n0 6\n0000000000 65535 f \n"
    for o in offsets:
        xref += ('%010d 00000 n \n' % o).encode('ascii')

    trailer = b"trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n%d\n%%%%EOF\n" % xref_offset

    pdf = header + body + xref + trailer
    with open(OUT, 'wb') as f:
        f.write(pdf)
    return OUT

if __name__ == '__main__':
    txt = read_md()
    out = make_pdf(txt)
    print('PDF creado:', out)
