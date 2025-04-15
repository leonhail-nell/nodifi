import { createRef, useEffect } from 'react';

export function useIntersectionObserver(onObserve: (isInterecting: boolean) => void) {
  const ref = createRef<Element>();

  useEffect(() => {
    const element = ref.current;

    if (!element) return;

    const observer = new IntersectionObserver((entries) => {
      onObserve(entries[0]?.isIntersecting ?? false);
    });

    if (element) {
      observer.observe(element);
    }

    return () => {
      if (element) {
        observer.unobserve(element);
      }
    };
  }, [ref, onObserve]);

  return { ref };
}
