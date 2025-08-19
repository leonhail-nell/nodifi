import { SimplePaletteColorOptions } from '@mui/material';
import { createSwatches } from './color/createSwatches';

export const getColorSwatches = (hexColor: string) => {
  const swatches = createSwatches(hexColor);

  return {
    lighter: swatches[3],
    light: swatches[5],
    main: swatches[7],
    dark: swatches[9],
    darker: swatches[11],
    contrastText: swatches[0],
  } as SimplePaletteColorOptions;
};
