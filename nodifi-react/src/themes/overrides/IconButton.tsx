declare module '@mui/material/IconButton' {
  interface IconButtonPropsSizeOverrides {
    xlarge: true;
  }
}

export const IconButton = () => {
  return {
    MuiIconButton: {
      root: {
        '&:hover': { backgroundColor: 'transparent' },
      },
      variants: [
        {
          props: { size: 'xlarge' },
          style: { fontSize: '4em' },
        },
      ],
    },
  };
};
