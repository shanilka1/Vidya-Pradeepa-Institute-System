const STATUS_TONE_MAP = {
  ACTIVE: 'success',
  PAID: 'success',
  PRESENT: 'success',
  SETTLED: 'success',
  READY: 'success',
  PENDING: 'warning',
  PARTIAL: 'warning',
  LATE: 'warning',
  INACTIVE: 'neutral',
  UNPAID: 'danger',
  ABSENT: 'danger',
  SUSPENDED: 'danger',
  REFUNDED: 'info',
};

export function StatusBadge({ status, tone }) {
  const normalized = String(status || '').toUpperCase();
  const resolvedTone = tone || STATUS_TONE_MAP[normalized] || 'neutral';

  return <span className={`vpi-badge vpi-badge-${resolvedTone}`}>{status}</span>;
}
