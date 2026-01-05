import { Box, BoxProps, styled } from '@mui/material';
import { ChangeEvent, forwardRef } from 'react';

type ColorInputButtonProps = {
  value: string;
  onChange: (value: ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) => void;
};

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
      <StyleBox color={value} sx={{ overflow: 'hidden' }}>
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
            // negative margins and oversized width and height for chrome color input bug
            width: '120%',
            height: '120%',
            marginLeft: '-4px',
            marginTop: '-4px',
          }}
          {...props}
        />
      </StyleBox>
    );
  }
);

ColorInputButton.displayName = 'ColorInputButton';
