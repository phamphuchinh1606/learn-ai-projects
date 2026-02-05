import { Link } from 'react-router-dom';

const NotFoundPage = () => {
    return (
        <div className="container py-20 text-center">
            <h1 className="text-display mb-4">404</h1>
            <p className="text-xl mb-8">Oops! Trang bạn tìm không tồn tại.</p>
            <Link to="/" className="btn-primary">
                Về Trang Chủ
            </Link>
        </div>
    );
};

export default NotFoundPage;
