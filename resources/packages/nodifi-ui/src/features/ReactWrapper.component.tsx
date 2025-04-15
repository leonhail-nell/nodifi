import { ElementType } from 'react';
import { Root, createRoot } from 'react-dom/client';
import { BrowserRouter } from 'react-router-dom';
import { BaseProvider } from '../providers/BaseProvider';

export type ReactWrapperType = ElementType;
export type ReactWrapperRoot = Root;

export interface RenderWrapperProps {
  apiUrl: string;
  token: string;
  root: Element | null;
  router: boolean;
  data?: object;
  afx?: boolean;
}

export const RenderWrapper = (
  Component: ElementType,
  { apiUrl, token, data, root, router = false, afx }: RenderWrapperProps
) => {
  const renderRoot = createRoot(root as Element);

  const renderComponents = () => (
    <BaseProvider apiUrl={apiUrl} token={token} afx={afx}>
      {!router ? (
        <BrowserRouter>
          <Component {...data} />
        </BrowserRouter>
      ) : (
        <Component {...data} />
      )}
    </BaseProvider>
  );

  renderRoot.render(renderComponents());

  return renderRoot;
};

export const UnmountWrapper = (root: Root | null) => {
  return root?.unmount();
};
