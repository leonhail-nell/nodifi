import { renderHook } from '@testing-library/react';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { useRouteHandle } from '../../hooks/useRouteHandle';
import type { RouteHandle } from '../../types/route';

vi.mock('react-router', () => ({
  useMatches: vi.fn(),
}));

// Get the mocked function after the mock is set up
const { useMatches } = await import('react-router');
const mockUseMatches = vi.mocked(useMatches);

describe('useRouteHandle hook', () => {
  beforeEach(() => {
    vi.clearAllMocks();
  });

  it('should return empty defaults when no matches exist', () => {
    mockUseMatches.mockReturnValue([]);

    const { result } = renderHook(() => useRouteHandle());

    expect(result.current).toEqual({});
  });

  it('should return empty defaults when matches have no handles', () => {
    mockUseMatches.mockReturnValue([
      {
        id: 'route1',
        pathname: '/test',
        params: {},
        data: undefined,
        loaderData: undefined,
        handle: undefined,
      },
      {
        id: 'route2',
        pathname: '/test/nested',
        params: {},
        data: undefined,
        loaderData: undefined,
        handle: undefined,
      },
    ]);

    const { result } = renderHook(() => useRouteHandle());

    expect(result.current).toEqual({});
  });

  it('should return handle from single route with static handle', () => {
    const routeHandle: RouteHandle = {
      showApplicationBar: false,
      showActionBar: true,
      showNavigation: false,
    };

    mockUseMatches.mockReturnValue([
      {
        id: 'route1',
        pathname: '/test',
        params: {},
        data: undefined,
        loaderData: undefined,
        handle: routeHandle,
      },
    ]);

    const { result } = renderHook(() => useRouteHandle());

    expect(result.current).toEqual(routeHandle);
  });

  it('should merge handles from multiple routes with later routes overriding earlier ones', () => {
    const handle1: RouteHandle = {
      showApplicationBar: true,
      showActionBar: true,
      showNavigation: true,
    };

    const handle2: RouteHandle = {
      showApplicationBar: false,
      showNavigation: false,
    };

    mockUseMatches.mockReturnValue([
      {
        id: 'route1',
        pathname: '/parent',
        params: {},
        data: undefined,
        loaderData: undefined,
        handle: handle1,
      },
      {
        id: 'route2',
        pathname: '/parent/child',
        params: {},
        data: undefined,
        loaderData: undefined,
        handle: handle2,
      },
    ]);

    const { result } = renderHook(() => useRouteHandle());

    expect(result.current).toEqual({
      showApplicationBar: false,
      showActionBar: true,
      showNavigation: false,
    });
  });

  it('should handle function-based handles by calling them with route data', () => {
    const routeData = { userId: 123, userName: 'John' };
    const handleFunction = vi.fn(
      (data: typeof routeData): RouteHandle => ({
        showApplicationBar: true,
        showActionBar: data.userId > 100,
        showNavigation: true,
      })
    );

    mockUseMatches.mockReturnValue([
      {
        id: 'route1',
        pathname: '/user',
        params: {},
        data: routeData,
        loaderData: routeData,
        handle: handleFunction,
      },
    ]);

    const { result } = renderHook(() => useRouteHandle());

    expect(handleFunction).toHaveBeenCalledWith(routeData);
    expect(result.current).toEqual({
      showApplicationBar: true,
      showActionBar: true,
      showNavigation: true,
    });
  });

  it('should merge static and function-based handles from multiple routes', () => {
    const staticHandle: RouteHandle = {
      showApplicationBar: true,
      showActionBar: true,
    };

    const routeData = { isAdmin: true };
    const handleFunction = vi.fn(
      (data: typeof routeData): RouteHandle => ({
        showActionBar: false,
        showNavigation: data.isAdmin,
      })
    );

    mockUseMatches.mockReturnValue([
      {
        id: 'route1',
        pathname: '/parent',
        params: {},
        data: undefined,
        loaderData: undefined,
        handle: staticHandle,
      },
      {
        id: 'route2',
        pathname: '/parent/child',
        params: {},
        data: routeData,
        loaderData: routeData,
        handle: handleFunction,
      },
    ]);

    const { result } = renderHook(() => useRouteHandle());

    expect(result.current).toEqual({
      showApplicationBar: true,
      showActionBar: false,
      showNavigation: true,
    });
  });

  it('should handle context property from route handles', () => {
    const handle1: RouteHandle = {
      showApplicationBar: true,
      context: 'applications' as const,
    };

    const handle2: RouteHandle = {
      context: 'individuals' as const,
    };

    mockUseMatches.mockReturnValue([
      {
        id: 'route1',
        pathname: '/applications',
        params: {},
        data: undefined,
        loaderData: undefined,
        handle: handle1,
      },
      {
        id: 'route2',
        pathname: '/applications/details',
        params: {},
        data: undefined,
        loaderData: undefined,
        handle: handle2,
      },
    ]);

    const { result } = renderHook(() => useRouteHandle());

    expect(result.current).toEqual({
      showApplicationBar: true,
      context: 'individuals',
    });
  });

  it('should skip routes without handles in the merge chain', () => {
    const handle1: RouteHandle = {
      showApplicationBar: true,
      showActionBar: true,
    };

    const handle3: RouteHandle = {
      showNavigation: false,
    };

    mockUseMatches.mockReturnValue([
      {
        id: 'route1',
        pathname: '/parent',
        params: {},
        data: undefined,
        loaderData: undefined,
        handle: handle1,
      },
      {
        id: 'route2',
        pathname: '/parent/middle',
        params: {},
        data: undefined,
        loaderData: undefined,
        handle: undefined,
      },
      {
        id: 'route3',
        pathname: '/parent/middle/child',
        params: {},
        data: undefined,
        loaderData: undefined,
        handle: handle3,
      },
    ]);

    const { result } = renderHook(() => useRouteHandle());

    expect(result.current).toEqual({
      showApplicationBar: true,
      showActionBar: true,
      showNavigation: false,
    });
  });

  it('should handle function returning partial handle properties', () => {
    const handleFunction = vi.fn(
      (): RouteHandle => ({
        showApplicationBar: false,
      })
    );

    mockUseMatches.mockReturnValue([
      {
        id: 'route1',
        pathname: '/test',
        params: {},
        data: null,
        loaderData: null,
        handle: handleFunction,
      },
    ]);

    const { result } = renderHook(() => useRouteHandle());

    expect(result.current).toEqual({
      showApplicationBar: false,
    });
  });

  it('should handle complex nested route hierarchy with mixed handle types', () => {
    const rootHandle: RouteHandle = {
      showApplicationBar: true,
      showActionBar: true,
      showNavigation: true,
    };

    const layoutData = { layout: 'full' };
    const layoutHandleFunction = vi.fn(
      (data: typeof layoutData): RouteHandle => ({
        showActionBar: data.layout === 'full',
      })
    );

    const pageHandle: RouteHandle = {
      showNavigation: false,
      context: 'applications' as const,
    };

    mockUseMatches.mockReturnValue([
      {
        id: 'root',
        pathname: '/',
        params: {},
        data: undefined,
        loaderData: undefined,
        handle: rootHandle,
      },
      {
        id: 'layout',
        pathname: '/layout',
        params: {},
        data: layoutData,
        loaderData: layoutData,
        handle: layoutHandleFunction,
      },
      {
        id: 'page',
        pathname: '/layout/page',
        params: {},
        data: undefined,
        loaderData: undefined,
        handle: pageHandle,
      },
    ]);

    const { result } = renderHook(() => useRouteHandle());

    expect(result.current).toEqual({
      showApplicationBar: true,
      showActionBar: true,
      showNavigation: false,
      context: 'applications',
    });
  });
});
