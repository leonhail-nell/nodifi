import { Box, BoxProps, styled } from '@mui/material';
import { forwardRef } from 'react';
import { ColorInputButtonProps } from './ColorInputButton.types';

const StyleBox = styled(Box)<BoxProps & { color: string }>(({ theme, color }) => ({
  minWidth: '38px',
  height: '38px',
  cursor: 'pointer',
  borderRadius: '4px',
  backgroundColor: color,
  boxShadow: theme.shadows[2],
  '& ::-webkit-color-swatch': {
    border: 'none',
  },
}));

export const ColorInputButton = forwardRef<HTMLInputElement, ColorInputButtonProps>(
  ({ value, onChange, ...props }: ColorInputButtonProps, ref) => {
    return (
      <StyleBox color={value}>
        <input
          ref={ref}
          value={value}
          onChange={onChange}
          type="color"
          style={{
            appearance: 'none',
            backgroundColor: 'transparent',
            border: 'none',
            cursor: 'pointer',
            width: '100%',
            height: '100%',
          }}
          {...props}
        />
      </StyleBox>
    );
  }
);
