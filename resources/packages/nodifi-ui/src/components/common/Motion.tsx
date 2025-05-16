import { AnimatePresence, MotionProps as FramerMotionProps, motion } from 'framer-motion';
import { MotionDefaults, MotionDirection, MotionVariants, TypeOfEasingValue } from '../../constants';

export interface MotionProps extends FramerMotionProps {
  children: React.ReactNode;
  type?: keyof typeof MotionVariants;
  value?: string | number;
  direction?: MotionDirection;
  ease?: TypeOfEasingValue;
  animate: boolean;
}

export const Motion = ({ children, value, direction, ease, type, animate, ...rest }: MotionProps) => {
  const variantType = type || MotionDefaults.Type;

  return (
    <AnimatePresence mode="wait">
      <motion.div
        style={{ display: 'flex' }}
        custom={{ value, direction, ease }}
        variants={MotionVariants}
        animate={animate ? variantType : undefined}
        {...rest}
      >
        {children}
      </motion.div>
    </AnimatePresence>
  );
};
