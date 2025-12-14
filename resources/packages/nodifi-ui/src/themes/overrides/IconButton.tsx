import { Theme } from '@mui/material/styles';

declare module '@mui/material/IconButton' {
  interface IconButtonPropsSizeOverrides {
    xlarge: true;
  }

  interface IconButtonPropsColorOverrides {
    grey: true;
  }
}

export const IconButton = (theme: Theme) => {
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
        {
          props: { color: 'grey' },
          style: {
            backgroundColor: theme.palette.grey[50],
            padding: 5,
            borderRadius: 5,
            width: 40,
            height: 40,
            cursor: 'default',
          },
        },
        {
          props: { color: 'success' },
          style: {
            borderRadius: 6,
            ':hover': {
              backgroundColor: theme.palette.success.lighter,
              color: theme.palette.success.main,
              '.MuiSvgIcon-root': {
                fill: theme.palette.success.main,
              },
            },
            '.MuiSvgIcon-root': {
              fill: theme.palette.grey[600],
            },
          },
        },
      ],
    },
  };
};
