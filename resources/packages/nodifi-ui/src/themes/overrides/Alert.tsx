export const Alert = () => {
  return {
    MuiAlert: {
      styleOverrides: {
        root: {
          '& .MuiAlertTitle-root': {
            color: 'inherit',
            fontSize: '1.1rem',
            fontWeight: 600,
          },
        },
      },
    },
  };
};
