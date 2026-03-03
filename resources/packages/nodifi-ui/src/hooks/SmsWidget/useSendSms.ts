import { clientApi } from '@nodifi/client-api';
import { SMSEnumsSmsStatus } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateSmsSchemaType } from '../../schemas';
import { pushNewOptimisticSms, updatePendingSms } from './smsOptimisticHelpers';

interface CreateSmsRequest extends CreateSmsSchemaType {
  recipientName?: string | null;
  smsSender: string;
}

export const useSendSms = (rowsPerPage: number, application?: string) => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useSendSms', application],
    mutationFn: (data: CreateSmsRequest) =>
      clientApi.post<
        App.SMS.Data.Responses.SmsMessageData,
        Omit<CreateSmsSchemaType, 'recipientId'> | Omit<CreateSmsSchemaType, 'mobileNumber'>
      >(
        `applications/${application}/sms/send`,
        data.recipientId === 'other'
          ? { message: data.message, mobileNumber: data.mobileNumber }
          : { message: data.message, recipientId: data.recipientId }
      ),
    onMutate: async (newSms: CreateSmsRequest) => {
      await queryClient.cancelQueries({ queryKey: ['applications', application, 'sms', 'messages', rowsPerPage] });

      return pushNewOptimisticSms(
        queryClient,
        ['applications', application, 'sms', 'messages', rowsPerPage, 1],
        newSms
      );
    },
    onError: (_, newSms, previousSmsList) => {
      updatePendingSms(
        queryClient,
        ['applications', application, 'sms', 'messages', rowsPerPage, 1],
        { ...newSms, status: SMSEnumsSmsStatus.FailedToSend },
        previousSmsList
      );
    },
    onSuccess: () => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'sms', 'messages'],
      });
    },
  });
};
