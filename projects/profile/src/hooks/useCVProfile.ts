import { useState, useEffect } from 'react';
import cvDataEn from '../data/cv_chinh.json';
import cvDataVi from '../data/cv_chinh_vi.json';
import { CVProfile } from '../types/cv';
import { useLanguage } from '../contexts/LanguageContext';

const useCVProfile = () => {
    const { language } = useLanguage();
    const [profile, setProfile] = useState<CVProfile | null>(null);
    const [loading, setLoading] = useState<boolean>(true);
    const [error, setError] = useState<Error | null>(null);

    useEffect(() => {
        try {
            setLoading(true);
            const data = language === 'vi' ? cvDataVi : cvDataEn;
            setProfile(data as unknown as CVProfile);
            setLoading(false);
        } catch (err) {
            setError(err as Error);
            setLoading(false);
        }
    }, [language]);

    return { profile, loading, error };
};

export default useCVProfile;
