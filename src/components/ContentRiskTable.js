import { Card, CardBody } from '@wordpress/components';

const ContentRiskTable = ({ data }) => {
    const getRiskLevel = (score) => {
        if (score >= 70) return 'high';
        if (score >= 40) return 'medium';
        return 'low';
    };

    return (
        <Card>
            <CardBody>
                <h2>Content Risk Score</h2>
                <p className="description">
                    Shows which content is being indexed by AI crawlers
                </p>
                
                {data.length === 0 ? (
                    <p>No crawler activity detected yet.</p>
                ) : (
                    <table className="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th>Content</th>
                                <th>Visits</th>
                                <th>Crawlers</th>
                                <th>Risk Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            {data.map((item) => (
                                <tr key={item.post_id}>
                                    <td>
                                        <a href={item.url} target="_blank" rel="noopener noreferrer">
                                            {item.title}
                                        </a>
                                    </td>
                                    <td>{item.visit_count}</td>
                                    <td>{item.crawler_count}</td>
                                    <td>
                                        <span className={`gcd-risk-badge gcd-risk-${getRiskLevel(item.risk_score)}`}>
                                            {item.risk_score}
                                        </span>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                )}
            </CardBody>
        </Card>
    );
};

export default ContentRiskTable;
