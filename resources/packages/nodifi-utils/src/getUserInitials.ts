export const getUserInitials = (firstName?: string, lastName?: string, fallback?: boolean): string => {
  if (!firstName && !lastName) return fallback ? '?' : '';

  const firstInitial = firstName?.charAt(0).toUpperCase() || '';
  const lastInitial = lastName?.charAt(0).toUpperCase() || '';

  return `${firstInitial}${lastInitial}`;
};
