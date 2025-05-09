export const BaseDrawerSizes = {
  sm: 440,
  lg: 630,
  xl: '60%',
} as const;

export type KeyOfBaseDrawerSizes = keyof typeof BaseDrawerSizes;
