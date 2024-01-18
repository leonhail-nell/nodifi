import { describe, expect, it } from 'vitest';
import { getColorSwatches } from '../common/getColorSwatches';

describe('getColorSwatches function', () => {
  it('should get color swatches', () => {
    const swatches = getColorSwatches('#eb4034');
    expect(swatches).toEqual({
      lighter: '#FBD8D5',
      light: '#F38E86',
      main: '#EB4034',
      dark: '#9E1910',
      darker: '#330805',
      contrastText: '#FFFFFF',
    });
  });
});
