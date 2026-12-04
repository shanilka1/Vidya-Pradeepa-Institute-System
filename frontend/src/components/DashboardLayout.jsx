import { StatusBadge } from './StatusBadge.jsx';

export function DashboardLayout({
  portalName,
  portalOwner,
  navItems,
  activeNav,
  onSelectNav,
  portalSwitcher,
  apiStatus = 'Checking...',
  children,
}) {
  const apiTone =
    apiStatus === 'API Connected'
      ? 'success'
      : apiStatus === 'API Offline'
        ? 'warning'
        : 'neutral';

  return (
    <div className="vpi-shell">
      <aside className="vpi-sidebar">
        <div className="vpi-brand">
          <div className="vpi-brand-mark">VP</div>
          <div>
            <div className="vpi-brand-title">Vidya Pradeepa</div>
            <div className="vpi-brand-sub">{portalName}</div>
          </div>
        </div>

        <div>
          <div className="vpi-nav-section-label">Navigation</div>
          <ul className="vpi-nav-list">
            {navItems.map((item) => (
              <li key={item.id}>
                <button
                  type="button"
                  className={`vpi-nav-item ${activeNav === item.id ? 'is-active' : ''}`}
                  onClick={() => onSelectNav(item.id)}
                >
                  <span>{item.label}</span>
                  {item.badge ? <StatusBadge status={item.badge} tone="info" /> : null}
                </button>
              </li>
            ))}
          </ul>
        </div>

        <div className="vpi-sidebar-footer">
          <div>
            <strong>Module Owner</strong>
          </div>
          <div>{portalOwner}</div>
        </div>
      </aside>

      <div className="vpi-main-area">
        <header className="vpi-topbar">
          <div className="vpi-topbar-left">{portalSwitcher}</div>
          <div className="vpi-topbar-right">
            <StatusBadge status={apiStatus} tone={apiTone} />
          </div>
        </header>

        <main className="vpi-content">{children}</main>
      </div>
    </div>
  );
}
