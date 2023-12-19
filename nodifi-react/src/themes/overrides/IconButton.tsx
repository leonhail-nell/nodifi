declare module '@mui/material/IconButton' {
  interface IconButtonPropsSizeOverrides {
    xlarge: true;
  }
}

export const IconButton = () => {
  return {
    MuiIconButton: {
      variants: [
        {
          props: { size: 'xlarge' },
          style: { fontSize: '4em' },
        },
      ],
    },
  };
};
