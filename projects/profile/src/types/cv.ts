export interface PersonalInfo {
    name: string;
    role: string;
    avatar: string;
    birthYear: string;
    phone: string;
    email: string;
    location: string;
    quote: string;
}

export interface Highlight {
    icon: string;
    title: string;
    subtitle: string;
    color: string;
    bgColor: string;
}

export interface ProfessionalSummary {
    experienceYears: number;
    description: string;
    highlights: Highlight[];
}

export interface CoreCompetency {
    title: string;
    description: string;
    icon: string;
    color: string;
    level: string;
}

export interface SkillCategory {
    title: string;
    icon: string;
    color: string;
    items: string[];
}

export interface Skills {
    frameworks: SkillCategory;
    languages: SkillCategory;
    database: SkillCategory;
    infrastructure: SkillCategory;
    aiTools: SkillCategory;
    [key: string]: SkillCategory;
}

export interface TechStackItem {
    icon: string;
    title: string;
    description: string;
    color: string;
    bgColor: string;
    tags: string[];
}

export interface TechStack {
    [key: string]: TechStackItem;
}

export interface Project {
    id: number;
    title: string;
    subtitle: string;
    role: string;
    period: string;
    url: string;
    description: string;
    tags: string[];
    icon: string;
    image: string;
    iconColor: string;
    bgColor: string;
}

export interface ExperienceHighlight {
    icon: string;
    text: string;
    type: string;
}

export interface ExperienceProject {
    name: string;
    desc: string;
}

export interface Experience {
    year: string;
    role: string;
    company: string;
    location: string;
    description: string;
    highlights: ExperienceHighlight[];
    responsibilities: string[];
    projects: ExperienceProject[];
    technologies: string[];
}

export interface EducationHighlight {
    text: string;
    icon: string;
}

export interface Education {
    degree: string;
    major: string;
    university: string;
    location: string;
    period: string;
    icon: string;
    highlights: EducationHighlight[];
}

export interface CVProfile {
    personalInfo: PersonalInfo;
    professionalSummary: ProfessionalSummary;
    coreCompetencies: CoreCompetency[];
    skills: Skills;
    projects: Project[];
    experience: Experience[];
    education: Education[];
}
