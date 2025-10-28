export const createPath = <TArgs extends ReadonlyArray<string> = []>(
  path: string,
  hrefFn: (...args: TArgs) => string
) =>
  ({
    path,
    href: hrefFn,
  }) as const;

export const createSimplePath = (pathAndHref: string) =>
  ({
    path: pathAndHref,
    href: () => `/${pathAndHref}` as const,
  }) as const;
