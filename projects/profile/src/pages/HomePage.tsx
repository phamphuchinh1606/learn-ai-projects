import useCVProfile from '../hooks/useCVProfile';
import AboutSection from '../components/home/AboutSection';
import ProfessionalSummary from '../components/home/ProfessionalSummary';
import CoreCompetencies from '../components/home/CoreCompetencies';
import Skills from '../components/home/Skills';
import Projects from '../components/home/Projects';
import Experience from '../components/home/Experience';
import Education from '../components/home/Education';
import ContactParams from '../components/home/ContactParams';

const HomePage = () => {
    const { profile, loading } = useCVProfile();

    const containerVariants = {
        hidden: { opacity: 0 },
        visible: {
            opacity: 1,
            transition: { staggerChildren: 0.1 }
        }
    };

    const itemVariants = {
        hidden: { opacity: 0, y: 20 },
        visible: {
            opacity: 1,
            y: 0,
            transition: { duration: 0.6, ease: [0.22, 1, 0.36, 1] }
        }
    };

    if (loading || !profile) {
        return <div className="container py-20 text-center">Loading profile...</div>;
    }

    return (
        <>
            <AboutSection
                personalInfo={profile.personalInfo}
                itemVariants={itemVariants}
            />

            <ProfessionalSummary
                summary={profile.professionalSummary}
                containerVariants={containerVariants}
                itemVariants={itemVariants}
            />

            <CoreCompetencies
                competencies={profile.coreCompetencies}
                containerVariants={containerVariants}
                itemVariants={itemVariants}
            />

            <Skills
                skills={profile.skills}
                containerVariants={containerVariants}
                itemVariants={itemVariants}
            />

            <Projects
                projects={profile.projects}
                containerVariants={containerVariants}
                itemVariants={itemVariants}
            />

            <Experience
                experience={profile.experience}
                containerVariants={containerVariants}
                itemVariants={itemVariants}
            />

            <Education
                education={profile.education}
                containerVariants={containerVariants}
                itemVariants={itemVariants}
            />

            <ContactParams />
        </>
    );
};

export default HomePage;
