import { useState, useEffect } from '@wordpress/element';
import { Card, CardBody, Spinner } from '@wordpress/components';
import StatsOverview from './StatsOverview';
import ContentRiskTable from './ContentRiskTable';
import RecentActivity from './RecentActivity';
import apiFetch from '@wordpress/api-fetch';

const Dashboard = () => {
    const [stats, setStats] = useState(null);
    const [contentRisk, setContentRisk] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        loadData();
    }, []);

    const loadData = async () => {
        try {
            const [statsData, riskData] = await Promise.all([
                apiFetch({ path: '/ghost-crawler/v1/stats' }),
                apiFetch({ path: '/ghost-crawler/v1/content-risk' })
            ]);
            
            setStats(statsData);
            setContentRisk(riskData);
        } catch (error) {
            console.error('Error loading data:', error);
        } finally {
            setLoading(false);
        }
    };

    if (loading) {
        return <Spinner />;
    }

    return (
        <div className="gcd-dashboard">
            <StatsOverview stats={stats} />
            <div className="gcd-dashboard-grid">
                <ContentRiskTable data={contentRisk} />
                <RecentActivity data={stats?.recent_activity || []} />
            </div>
        </div>
    );
};

export default Dashboard;
