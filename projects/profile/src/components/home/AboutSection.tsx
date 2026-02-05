import { motion, Variants } from 'framer-motion';
import { PersonalInfo } from '../../types/cv';

interface AboutSectionProps {
    personalInfo: PersonalInfo;
    itemVariants: Variants;
}

const AboutSection: React.FC<AboutSectionProps> = ({ personalInfo, itemVariants }) => {
    return (
        <section id="about" className="container pb-10">
            <h2 className="section-title">Personal <span className="text-accent">Information</span></h2>

            <div className="bento-grid">
                {/* Avatar Card (1/3) */}
                <motion.div
                    initial="hidden"
                    whileInView="visible"
                    viewport={{ once: true }}
                    variants={itemVariants}
                    className="bento-card"
                    style={{ padding: '0', overflow: 'hidden', minHeight: '300px' }}
                >
                    <img
                        src={personalInfo.avatar}
                        alt={personalInfo.name}
                        style={{ width: '100%', height: '100%', objectFit: 'cover' }}
                    />
                </motion.div>

                {/* Info Card (2/3) */}
                <motion.div
                    initial="hidden"
                    whileInView="visible"
                    viewport={{ once: true }}
                    variants={itemVariants}
                    className="bento-card col-span-2"
                    style={{ justifyContent: 'center' }}
                >
                    <h3 className="bento-title" style={{ fontSize: '2.5rem', marginBottom: '8px' }}>{personalInfo.name}</h3>
                    <p className="text-accent" style={{ fontWeight: 700, fontSize: '1.25rem', marginBottom: '24px' }}>
                        {personalInfo.role}
                    </p>

                    <div className="bento-meta" style={{ display: 'flex', flexDirection: 'column', gap: '16px' }}>
                        <div style={{ display: 'flex', alignItems: 'center', gap: '12px' }}>
                            <p className="text-xs uppercase tracking-widest text-slate-500" style={{ minWidth: '120px' }}>Birth Year</p>
                            <p className="text-lg font-bold">{personalInfo.birthYear}</p>
                        </div>
                        <div style={{ display: 'flex', alignItems: 'center', gap: '12px' }}>
                            <p className="text-xs uppercase tracking-widest text-slate-500" style={{ minWidth: '120px' }}>Phone</p>
                            <p className="text-lg font-bold">{personalInfo.phone}</p>
                        </div>
                        <div style={{ display: 'flex', alignItems: 'center', gap: '12px' }}>
                            <p className="text-xs uppercase tracking-widest text-slate-500" style={{ minWidth: '120px' }}>Email</p>
                            <p className="text-lg font-bold text-accent">{personalInfo.email}</p>
                        </div>
                        <div style={{ display: 'flex', alignItems: 'baseline', gap: '12px' }}>
                            <p className="text-xs uppercase tracking-widest text-slate-500" style={{ minWidth: '120px' }}>Location</p>
                            <p className="text-lg font-bold">{personalInfo.location}</p>
                        </div>
                    </div>
                </motion.div>
            </div>
        </section>
    );
};

export default AboutSection;
