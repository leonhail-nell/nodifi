import { clientApi } from '@nodifi/client-api';
import { SMSEnumsSmsStatus } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { SmsOptimisticPayload, pushNewOptimisticSms, updatePendingSms } from './smsOptimisticHelpers';

export const useSendIndividualSms = (rowsPerPage: number, individualId?: string) => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useSendIndividualSms', individualId],
    mutationFn: (data: SmsOptimisticPayload) =>
      clientApi.post<App.SMS.Data.Responses.SmsMessageData, { message: string; mobileNumber?: string }>(
        `individuals/${individualId}/sms/send`,
        { message: data.message, ...(data.mobileNumber ? { mobileNumber: data.mobileNumber } : {}) }
      ),
    onMutate: async (newSms: SmsOptimisticPayload) => {
      await queryClient.cancelQueries({ queryKey: ['individuals', individualId, 'sms', 'messages', rowsPerPage] });

      return pushNewOptimisticSms(
        queryClient,
        ['individuals', individualId, 'sms', 'messages', rowsPerPage, 1],
        newSms
      );
    },
    onError: (_, newSms, previousSmsList) => {
      updatePendingSms(
        queryClient,
        ['individuals', individualId, 'sms', 'messages', rowsPerPage, 1],
        { ...newSms, status: SMSEnumsSmsStatus.FailedToSend },
        previousSmsList
      );
    },
    onSuccess: () => {
      queryClient.invalidateQueries({
        queryKey: ['individuals', individualId, 'sms', 'messages'],
      });
    },
  });
};
