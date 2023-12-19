export const EasingValue = {
  Default: [0.175, 0.85, 0.42, 0.96],
  Spring: [0.175, 0.85, 0.2, 1.15],
  Linear: [0, 0, 1, 1],
} as const;

export const MotionDefaults = {
  Type: 'slide',
  Initial: 'exit',
} as const;

export type MotionDirection = 'up' | 'down' | 'left' | 'right';

export interface CustomMotion {
  value: string | number;
  direction?: MotionDirection;
}

export const createFadeMotion = (custom: CustomMotion, duration = 0.1) => ({
  opacity: custom.value,
  display: 'flex',
  transition: { duration, ease: EasingValue.Default },
});

export const createSlideMotion = (custom: CustomMotion, duration = 0.2) => ({
  x: custom.direction === 'left' ? -custom.value : custom.direction === 'right' ? custom.value : 0,
  y: custom.direction === 'up' ? -custom.value : custom.direction === 'down' ? custom.value : 0,
  transition: { duration, ease: EasingValue.Default },
});

export const createRotateMotion = (custom: CustomMotion, duration: 0.2) => ({
  transform: `rotate(${custom.value ?? 180}deg)`,
  transition: { duration, ease: EasingValue.Spring },
});

export const createStretchMotion = (custom: CustomMotion, duration = 0.2) => ({
  width: custom.value ?? '100%',
  transition: { duration, ease: EasingValue.Spring },
});

export const createSpinMotion = (custom: CustomMotion, duration = 1) => ({
  transform: `rotate(${custom.value ?? -360}deg)`,
  transition: {
    duration,
    ease: EasingValue.Linear,
    repeat: Infinity,
  },
});

export const MotionVariants = {
  fade: (custom: CustomMotion) => createFadeMotion(custom, 0.1),
  slide: (custom: CustomMotion) => createSlideMotion(custom, 0.2),
  rotate: (custom: CustomMotion) => createRotateMotion(custom, 0.2),
  stretch: (custom: CustomMotion) => createStretchMotion(custom, 0.2),
  spin: (custom: CustomMotion) => createSpinMotion(custom, 1),
};
