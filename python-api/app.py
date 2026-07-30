from flask import Flask, request, jsonify
from flask_cors import CORS
from docx import Document
import PyPDF2
#Used for pattern matching (email, phone number, skills).
import re
from io import BytesIO
import json

app = Flask(__name__)
CORS(app)

# LOAD SKILLS FROM JSON FILE
with open("js/skills.json", "r", encoding="utf-8") as f:
    SKILL_DATA = json.load(f)

# merge all categories into one dictionary
skill_keywords = {}
for category in SKILL_DATA:
    skill_keywords.update(SKILL_DATA[category])


# TEXT EXTRACTION
def extract_text(file, filename):
    text = ""
    ext = filename.split('.')[-1].lower()

    if ext == "pdf":
        pdf_reader = PyPDF2.PdfReader(file)
        for page in pdf_reader.pages:
            page_text = page.extract_text()
            if page_text:
                text += page_text

    elif ext == "docx":
        doc = Document(BytesIO(file.read()))
        for para in doc.paragraphs:
            text += para.text + " "

    elif ext == "doc":
        text = file.read().decode(errors="ignore")

    return text.lower()


# SKILL ANALYSIS (IMPROVED)
def analyze_skills(text):

    found = []
    score = 0

    for skill, weight in skill_keywords.items():

        # safer matching (prevents false matches)
        if re.search(rf"\b{re.escape(skill)}\b", text):
            found.append(skill)
            score += weight

    # normalize score (REALISTIC scaling)
    max_possible = sum(skill_keywords.values())
    final_score = (score / max_possible) * 100

    return found, round(final_score, 2)


# EXPERIENCE
def analyze_experience(text):
    score = 0

    years = re.findall(r"(\d+)\+?\s*(years|year)", text)

    if years:
        max_years = max([int(y[0]) for y in years])
        score += min(max_years * 8, 30)

    if "intern" in text:
        score += 5
    if "experience" in text:
        score += 10
    if "developer" in text:
        score += 10

    return min(score, 30)


# EDUCATION
def analyze_education(text):
    keywords = ["bachelor", "master", "bs", "ms", "university", "college"]
    return min(sum(5 for k in keywords if k in text), 15)


# PROJECTS
def analyze_projects(text):
    score = 0

    if "project" in text:
        score += 10
    if "github" in text:
        score += 10

    return min(score, 20)


# STRUCTURE
def analyze_structure(text):
    sections = ["experience", "education", "skills", "project", "contact"]
    return min(sum(3 for s in sections if s in text), 15)


# CONTACT
def analyze_contact(text):
    score = 0

    if re.search(r"[a-zA-Z0-9_.+-]+@[a-zA-Z0-9-]+\.[a-zA-Z0-9-.]+", text):
        score += 5

    if re.search(r"\+?\d[\d\s-]{9,}", text):
        score += 5

    return min(score, 10)


# LOCATION
def detect_location(text):
    locations = [
        "karachi", "lahore", "islamabad", "rawalpindi",
        "faisalabad", "multan", "peshawar", "quetta",
        "dubai", "abu dhabi", "london", "new york",
        "toronto", "remote"
    ]

    for loc in locations:
        if loc in text:
            return loc

    return "pakistan"


# ROLE MAP
ROLE_MAP = {
    "technical": [
        "software engineer",
        "backend developer",
        "frontend developer",
        "full stack developer",
        "mobile app developer"
    ],

    "design": [
        "ui/ux designer",
        "graphic designer",
        "web designer"
    ],

    "marketing": [
        "digital marketing specialist",
        "seo specialist",
        "social media manager"
    ],

    "finance": [
        "accountant",
        "financial analyst"
    ],

    "business": [
        "business analyst",
        "project manager"
    ]
}

def convert_skills_to_roles(skills, skill_data):

    roles = set()

    for skill in skills:

        for category, skills_dict in skill_data.items():

            if skill in skills_dict:

                if category in ROLE_MAP:
                    for role in ROLE_MAP[category]:
                        roles.add(role)

    return list(roles)

# JOB LINKS (fixed)
def generate_job_links(skills, location):

    roles = convert_skills_to_roles(skills, SKILL_DATA)

    indeed = []
    linkedin = []

    for role in roles:
        indeed.append({
            "skill": role,   
            "url": f"https://pk.indeed.com/jobs?q={role}&l={location}"
        })

        linkedin.append({
            "skill": role,   
            "url": f"https://www.linkedin.com/jobs/search/?keywords={role}&location={location}"
        })

    return indeed, linkedin


# FEEDBACK
def generate_feedback(text, skills):

    feedback = []

    if len(text) < 200:
        feedback.append("Resume is too short.")

    if not skills:
        feedback.append("No skills detected.")

    if "experience" not in text:
        feedback.append("Add experience section.")

    if "project" not in text:
        feedback.append("Add projects.")

    return feedback


# MAIN API
@app.route('/analyze', methods=['POST'])
def analyze_resume():

    try:
        file = request.files['resume']
        text = extract_text(file, file.filename)

        location = detect_location(text)

        skills, skill_score = analyze_skills(text)

        exp_score = analyze_experience(text)
        edu_score = analyze_education(text)
        proj_score = analyze_projects(text)
        struct_score = analyze_structure(text)
        contact_score = analyze_contact(text)

        total_score = (
            skill_score +
            exp_score +
            edu_score +
            proj_score +
            struct_score +
            contact_score
        )

        # normalize ATS properly (REALISTIC)
        ats_score = min(round(total_score, 2), 100)

        indeed_jobs, linkedin_jobs = generate_job_links(skills, location)

        return jsonify({
            "skills": skills,
            "ats_score": ats_score,
            "location": location,
            "indeed_jobs": indeed_jobs,
            "linkedin_jobs": linkedin_jobs,
            "feedback": generate_feedback(text, skills),
            "breakdown": {
                "skills": skill_score,
                "experience": exp_score,
                "education": edu_score,
                "projects": proj_score,
                "structure": struct_score,
                "contact": contact_score
            },
            "resume_text": text
        })

    except Exception as e:
        return jsonify({"error": str(e)}), 500


if __name__ == '__main__':
    app.run(debug=True, host='0.0.0.0', port=5000)