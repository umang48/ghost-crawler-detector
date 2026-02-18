import { render } from '@wordpress/element';
import Dashboard from './components/Dashboard';
import './style.css';

const root = document.getElementById('gcd-dashboard-root');

if (root) {
    render(<Dashboard />, root);
}
