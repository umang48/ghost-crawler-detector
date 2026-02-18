import { Card, CardBody } from '@wordpress/components';

const StatsOverview = ({ stats }) => {
    if (!stats) return null;

    return (
        <div className="gcd-stats-overview">
            <Card>
                <CardBody>
                    <h3>Total Crawler Visits</h3>
                    <div className="gcd-stat-number">{stats.total_visits}</div>
                </CardBody>
            </Card>
            
            <Card>
                <CardBody>
                    <h3>Unique Crawlers</h3>
                    <div className="gcd-stat-number">{stats.crawler_breakdown?.length || 0}</div>
                </CardBody>
            </Card>
            
            <Card>
                <CardBody>
                    <h3>Top Crawler</h3>
                    <div className="gcd-stat-text">
                        {stats.crawler_breakdown?.[0]?.crawler_type || 'N/A'}
                    </div>
                    <div className="gcd-stat-subtext">
                        {stats.crawler_breakdown?.[0]?.count || 0} visits
                    </div>
                </CardBody>
            </Card>
        </div>
    );
};

export default StatsOverview;
