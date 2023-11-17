import { ComponentType, FC, ReactElement, ReactNode } from 'react';

interface GenericProvider {
  (props: { children: ReactNode }): ReactElement;
}

export const withGenericProvider = <P extends object>(
  Provider: GenericProvider,
  Component: ComponentType<P>
): FC<P> => {
  return (props: P): ReactElement => {
    return (
      <Provider>
        <Component {...props} />
      </Provider>
    );
  };
};
