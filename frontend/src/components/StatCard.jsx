export function StatCard({ label, value, hint }) {
  return (
    <div className="vpi-card">
      <div className="vpi-stat-label">{label}</div>
      <div className="vpi-stat-value">{value}</div>
      {hint ? <div className="vpi-stat-hint">{hint}</div> : null}
    </div>
  );
}
