// eslint-disable-next-line @typescript-eslint/no-explicit-any
export const convertModule = () => (m: any) => {
  const { default: Component, ...rest } = m;
  return {
    ...rest,
    Component,
  };
};
