import { describe, expect, it } from 'vitest';
import { getColorSwatches } from '../../getColorSwatches';

describe('getColorSwatches function', () => {
  it('should get color swatches', () => {
    const swatches = getColorSwatches('#eb4034');
    expect(swatches).toEqual({
      lighter: '#FBD8D5',
      light: '#F38E86',
      main: '#EB4034',
      dark: '#9E1910',
      darker: '#330805',
      contrastText: '#000000',
    });
  });

  it('should set the correct contrast text color for a light color', () => {
    const swatches = getColorSwatches('#d2fad2');
    expect(swatches).toEqual({
      lighter: '#F6FEF6',
      light: '#E3FCE3',
      main: '#D2FAD2',
      dark: '#2CE82C',
      darker: '#095309',
      contrastText: '#000000',
    });
  });

  it('should set the correct contrast text color for a dark color', () => {
    const swatches = getColorSwatches('#170707');
    expect(swatches).toEqual({
      lighter: '#E8B5B5',
      light: '#AC3535',
      main: '#170707',
      dark: '#100505',
      darker: '#040101',
      contrastText: '#FFFFFF',
    });
  });
});
