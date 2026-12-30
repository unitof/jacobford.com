"""Regenerate the PDF from the web résumé's content. Requires reportlab."""
import json
from pathlib import Path
from xml.sax.saxutils import escape
from reportlab.pdfgen import canvas
from reportlab.lib.colors import HexColor
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.lib.styles import ParagraphStyle
from reportlab.platypus import Paragraph

root = Path(__file__).resolve().parents[1]
data = json.loads((root / 'resume/content.json').read_text())
pdfmetrics.registerFont(TTFont('Fanwood', str(root / 'type/fanwood-jf-regular-wf.ttf')))
pdfmetrics.registerFont(TTFont('Raleway', str(root / 'type/raleway-medium-wf.ttf')))
c = canvas.Canvas(str(root / 'card/jacobford_resume.pdf'), pagesize=(612, 792), pageCompression=1)
c.setTitle('Jacob Ford — Résumé')
c.setAuthor('Jacob Ford')
c.setSubject('Design & engineering')
ink = HexColor('#292929')
muted = HexColor('#555555')
rule = HexColor('#ababab')
left, right = 44, 568
def txt(s, x, y, font='Fanwood', size=11, color=ink):
    c.setFillColor(color)
    c.setFont(font, size)
    c.drawString(x, y, s)
def para(s, x, y, width=right-left, size=11, leading=13, font='Fanwood', color=ink):
    p = Paragraph(escape(s), ParagraphStyle('text', fontName=font, fontSize=size, leading=leading, textColor=color, spaceAfter=0))
    _, h = p.wrap(width, 1000)
    p.drawOn(c, x, y-h)
    return y-h
def line(y):
    c.setStrokeColor(rule)
    c.setLineWidth(.5)
    c.line(left, y, right, y)
txt('JACOB FORD', left, 745, 'Raleway', 27)
txt(data['headline'], left, 725, size=16)
txt('jacobford.com  ·  j@cobford.com', left, 707, 'Raleway', 9, muted)
c.linkURL('https://jacobford.com', (left,704,left+76,717), relative=0, thickness=0)
c.linkURL('mailto:j@cobford.com', (left+85,704,left+180,717), relative=0, thickness=0)
y=para(data['summary'], left, 693, size=11.5, leading=14)-10
for section in data['sections']:
    line(y)
    y-=13
    txt(section['heading'].upper(), left, y, 'Raleway', 9, muted)
    y-=12
    for entry in section['entries']:
        if entry['title']:
            txt(entry['title'], left, y, 'Raleway', 10.6)
            if entry['date']:
                c.setFont('Raleway', 9)
                c.setFillColor(muted)
                c.drawRightString(right, y, entry['date'])
            y-=12
        if entry['role']:
            txt(entry['role'], left, y, 'Fanwood', 10.7, muted)
            y-=4
        if entry['description']:
            y=para(entry['description'], left, y, size=11.2, leading=12.6)
        y-=14
if y < 35:
    raise RuntimeError(f'Resume overflows printable area: {y}')
c.save()
print(f'Bottom margin: {y:.1f}pt')
