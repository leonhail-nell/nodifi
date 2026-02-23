import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { useCurrentUser } from './useCurrentUser';

export const useImpersonation = () => {
  const { impersonation } = useCurrentUser();

  const startMutation = useMutation({
    mutationFn: (userId: string) => clientApi.post(`users/impersonation/start/${userId}`),
    onSuccess: () => window.location.reload(),
  });

  const stopMutation = useMutation({
    mutationFn: () => clientApi.post('users/impersonation/stop'),
    onSuccess: () => window.location.reload(),
  });

  return {
    startImpersonation: startMutation.mutate,
    stopImpersonation: stopMutation.mutate,
    isStarting: startMutation.isPending,
    isStopping: stopMutation.isPending,
    isImpersonating: impersonation?.active ?? false,
    impersonatorName: impersonation?.impersonatorName ?? '',
  };
};
