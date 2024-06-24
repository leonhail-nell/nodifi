import { SimplePaletteColorOptions } from '@mui/material';
import { createSwatches } from './color';

export const getColorSwatches = (hexColor: string) => {
  const swatches = createSwatches(hexColor);

  return {
    lighter: swatches[2],
    light: swatches[4],
    main: swatches[6],
    dark: swatches[8],
    darker: swatches[10],
    contrastText: swatches[0],
  } as SimplePaletteColorOptions;
};
