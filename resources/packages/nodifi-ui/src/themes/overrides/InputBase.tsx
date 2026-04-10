import { Components } from '@mui/material/styles';
import React from 'react';

export const InputBase = (): Pick<Components, 'MuiInputBase'> => {
  return {
    MuiInputBase: {
      defaultProps: {
        slotProps: {
          input: {
            // Prevent 1Password extension from injecting into text fields — causes browser crashes in nested iframes (e.g. Salesforce Canvas Stack)
            // @see https://www.1password.community/discussions/1password/1password-extension-causes-browser-crash-when-used-in-an-iframe-within-another-i/54219
            'data-1p-ignore': true,
          } as React.InputHTMLAttributes<HTMLInputElement>,
        },
      },
    },
  };
};
