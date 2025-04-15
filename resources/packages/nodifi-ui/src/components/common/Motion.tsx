import { AnimatePresence, motion } from 'framer-motion';
import { MotionDefaults, MotionDirection, MotionVariants } from '../../constants';

export interface MotionProps {
  children: React.ReactNode;
  type?: keyof typeof MotionVariants;
  value?: string | number;
  direction?: MotionDirection;
  animate: boolean;
}

export const Motion = ({ children, value, direction, type, animate, ...rest }: MotionProps) => {
  const variantType = type || MotionDefaults.Type;

  return (
    <AnimatePresence mode="wait">
      <motion.div
        style={{ display: 'flex' }}
        custom={{ value, direction }}
        variants={MotionVariants}
        animate={animate ? variantType : undefined}
        {...rest}
      >
        {children}
      </motion.div>
    </AnimatePresence>
  );
};
