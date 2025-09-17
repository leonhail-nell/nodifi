export const EasingValue = {
  Default: [0.175, 0.85, 0.42, 0.96],
  Spring: [0.175, 0.85, 0.2, 1.15],
  Linear: [0, 0, 1, 1],
  BackOut: 'backOut',
} as const;
export type KeyOfEasingValue = keyof typeof EasingValue;
export type TypeOfEasingValue = (typeof EasingValue)[KeyOfEasingValue];

export const MotionDefaults = {
  Type: 'slide',
  Initial: 'exit',
} as const;
export type KeyOfMotionDefaults = keyof typeof MotionDefaults;
export type TypeOfMotionDefaults = (typeof MotionDefaults)[KeyOfMotionDefaults];

export type MotionDirection = 'up' | 'down' | 'left' | 'right';

export interface CustomMotion {
  value: string | number;
  direction?: MotionDirection;
  ease?: TypeOfEasingValue;
  index?: number;
}

export const createFadeMotion = (custom: CustomMotion, duration = 0.1) => ({
  opacity: custom.value,
  display: 'flex',
  transition: { duration, ease: EasingValue.Default },
});

export const createSlideMotion = (custom: CustomMotion, duration = 0.2, ease = EasingValue.Default) => ({
  x: custom.direction === 'left' ? -custom.value : custom.direction === 'right' ? custom.value : 0,
  y: custom.direction === 'up' ? -custom.value : custom.direction === 'down' ? custom.value : 0,
  transition: { duration, ease: custom.ease ?? ease },
});

export const createRotateMotion = (custom: CustomMotion, duration: 0.2, ease = EasingValue.Spring) => ({
  transform: `rotate(${custom.value ?? 180}deg)`,
  transition: { duration, ease: custom.ease ?? ease },
});

export const createStretchMotion = (custom: CustomMotion, duration = 0.2, ease = EasingValue.Spring) => ({
  width: custom.value ?? '100%',
  transition: { duration, ease: custom.ease ?? ease },
});

export const createGrowMotion = (custom: CustomMotion, duration = 0.2, ease = EasingValue.Spring) => ({
  height: custom.value ?? '100%',
  transition: { duration, ease: custom.ease ?? ease },
});

export const createSpinMotion = (custom: CustomMotion, duration = 1) => ({
  transform: `rotate(${custom.value ?? -360}deg)`,
  transition: {
    duration,
    ease: EasingValue.Linear,
    repeat: Infinity,
  },
});

export const createSlideAndFadeIn = () => ({
  translateY: 0,
  translateX: 0,
  opacity: 1,
  transition: {
    duration: 0.8,
    type: 'tween',
    ease: EasingValue.BackOut,
  },
});

export const pulseAnimation = (custom: CustomMotion) => ({
  opacity: [0.2, 1, 0.2],
  scale: [0.3, 1, 0.3],
  transition: {
    duration: 1,
    repeat: Infinity,
    delay: custom.index ? custom.index * 0.2 : 0,
  },
});

export const MotionVariants = {
  fade: (custom: CustomMotion) => createFadeMotion(custom, 0.1),
  slide: (custom: CustomMotion) => createSlideMotion(custom, 0.2),
  rotate: (custom: CustomMotion) => createRotateMotion(custom, 0.2),
  stretch: (custom: CustomMotion) => createStretchMotion(custom, 0.2),
  grow: (custom: CustomMotion) => createGrowMotion(custom, 0.2),
  spin: (custom: CustomMotion) => createSpinMotion(custom, 1),
  slideAndFadeIn: createSlideAndFadeIn,
  pulse: pulseAnimation,
};
