export function Button({
  children,
  variant = 'primary',
  type = 'button',
  className = '',
  ...props
}) {
  const variantClass =
    variant === 'outline'
      ? 'vpi-btn-outline'
      : variant === 'danger'
        ? 'vpi-btn-danger'
        : 'vpi-btn-primary';

  return (
    <button
      type={type}
      className={`vpi-btn ${variantClass} ${className}`.trim()}
      {...props}
    >
      {children}
    </button>
  );
}
