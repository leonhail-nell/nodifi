import { ElementType, FC, ReactElement } from 'react';
import { BrowserRouter } from 'react-router-dom';

export const withBrowserRouter = <P extends object>(Component: ElementType): FC<P> => {
  return (props: P): ReactElement => (
    <BrowserRouter>
      <Component {...props} />
    </BrowserRouter>
  );
};
