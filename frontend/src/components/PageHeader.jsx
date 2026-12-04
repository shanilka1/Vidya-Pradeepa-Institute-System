export function PageHeader({ title, subtitle, actions }) {
  return (
    <div className="vpi-page-header">
      <div>
        <h1 className="vpi-page-title">{title}</h1>
        {subtitle ? <p className="vpi-page-subtitle">{subtitle}</p> : null}
      </div>
      {actions ? <div style={{ display: 'flex', gap: '8px' }}>{actions}</div> : null}
    </div>
  );
}
