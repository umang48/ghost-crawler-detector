import { Card, CardBody } from '@wordpress/components';

const RecentActivity = ({ data }) => {
    return (
        <Card>
            <CardBody>
                <h2>Recent Activity (30 Days)</h2>
                
                {data.length === 0 ? (
                    <p>No recent activity.</p>
                ) : (
                    <div className="gcd-activity-chart">
                        {data.map((item) => (
                            <div key={item.date} className="gcd-activity-item">
                                <div className="gcd-activity-date">{item.date}</div>
                                <div className="gcd-activity-bar">
                                    <div 
                                        className="gcd-activity-bar-fill" 
                                        style={{ width: `${Math.min(100, (item.count / 10) * 100)}%` }}
                                    />
                                </div>
                                <div className="gcd-activity-count">{item.count}</div>
                            </div>
                        ))}
                    </div>
                )}
            </CardBody>
        </Card>
    );
};

export default RecentActivity;
