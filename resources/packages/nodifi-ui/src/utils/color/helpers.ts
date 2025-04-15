export function luminanceFromRGB(r: number, g: number, b: number) {
  const [R, G, B]: number[] = [r, g, b].map((c) => {
    c /= 255;
    return c < 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
  });
  if (R === undefined || G === undefined || B === undefined) {
    throw new Error('Could not parse RGB Color');
  }
  return 21.26 * R + 71.52 * G + 7.22 * B;
}

export function luminanceFromHex(H: string) {
  const { r, g, b } = hexToRGB(H);
  return round(luminanceFromRGB(parseInt(r, 16), parseInt(g, 16), parseInt(b, 16)), 2);
}

export function lightnessFromHSLum(H: number, S: number, Lum: number) {
  const values = [...Array(100).keys()].map((L) => {
    const { r, g, b } = HSLtoRGB(H, S, L);
    return Math.abs(Lum - luminanceFromRGB(r, g, b));
  });

  const lowest = values.reduce((prev, curr) => {
    return prev > curr ? curr : prev;
  });

  return values.indexOf(lowest);
}

export function hexToRGB(H: string) {
  if (H.length === 6 && !H.startsWith(`#`)) {
    H = `#${H}`;
  }

  const color = { r: `0`, g: `0`, b: `0` };
  if (H.length === 4) {
    color.r = `0x${H[1]}${H[1]}`;
    color.g = `0x${H[2]}${H[2]}`;
    color.b = `0x${H[3]}${H[3]}`;
  } else if (H.length === 7) {
    color.r = `0x${H[1]}${H[2]}`;
    color.g = `0x${H[3]}${H[4]}`;
    color.b = `0x${H[5]}${H[6]}`;
  }

  return color;
}

export function hexToHSL(hex: string): { h: number; s: number; l: number } {
  const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);

  if (!result) {
    throw new Error('Could not parse Hex Color');
  }

  const [, rStr, gStr, bStr] = result;

  if (!rStr || !gStr || !bStr) {
    throw new Error('Could not parse color values');
  }

  const rHex = parseInt(rStr, 16);
  const gHex = parseInt(gStr, 16);
  const bHex = parseInt(bStr, 16);

  const r = rHex / 255;
  const g = gHex / 255;
  const b = bHex / 255;

  const max = Math.max(r, g, b);
  const min = Math.min(r, g, b);

  const color = {
    h: (max + min) / 2,
    s: (max + min) / 2,
    l: (max + min) / 2,
  };

  if (max === min) {
    // Achromatic
    return { h: 0, s: 0, l: color.l };
  }

  const d = max - min;
  color.s = color.l > 0.5 ? d / (2 - max - min) : d / (max + min);
  switch (max) {
    case r:
      color.h = (g - b) / d + (g < b ? 6 : 0);
      break;
    case g:
      color.h = (b - r) / d + 2;
      break;
    case b:
      color.h = (r - g) / d + 4;
      break;
  }
  color.h /= 6;

  color.s = color.s * 100;
  color.s = Math.round(color.s);
  color.l = color.l * 100;
  color.l = Math.round(color.l);
  color.h = Math.round(360 * color.h);

  return color;
}

export function HSLtoRGB(h: number, s: number, l: number) {
  s /= 100;
  l /= 100;

  const c = (1 - Math.abs(2 * l - 1)) * s;
  const x = c * (1 - Math.abs(((h / 60) % 2) - 1));
  const m = l - c / 2;

  const color = { r: 0, g: 0, b: 0 };

  if (h >= 0 && h < 60) {
    color.r = c;
    color.g = x;
    color.b = 0;
  } else if (h >= 60 && h < 120) {
    color.r = x;
    color.g = c;
    color.b = 0;
  } else if (h >= 120 && h < 180) {
    color.r = 0;
    color.g = c;
    color.b = x;
  } else if (h >= 180 && h < 240) {
    color.r = 0;
    color.g = x;
    color.b = c;
  } else if (h >= 240 && h < 300) {
    color.r = x;
    color.g = 0;
    color.b = c;
  } else if (h >= 300 && h < 360) {
    color.r = c;
    color.g = 0;
    color.b = x;
  }

  return {
    r: Math.round((color.r + m) * 255),
    g: Math.round((color.g + m) * 255),
    b: Math.round((color.b + m) * 255),
  };
}

export function HSLToHex(h: number, s: number, l: number): string {
  const hDecimal = l / 100;
  const a = (s * Math.min(hDecimal, 1 - hDecimal)) / 100;
  const f = (n: number) => {
    const k = (n + h / 30) % 12;
    const color = hDecimal - a * Math.max(Math.min(k - 3, 9 - k, 1), -1);

    // Convert to Hex and prefix with "0" if required
    return Math.round(255 * color)
      .toString(16)
      .padStart(2, '0');
  };
  return `#${f(0)}${f(8)}${f(4)}`;
}

export function round(value: number, precision = 0) {
  const multiplier = Math.pow(10, precision);
  return Math.round(value * multiplier) / multiplier;
}
