import { clientApi } from '@nodifi/client-api';
import { TypeOfSMSEnumsSmsStatus } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateSmsSchemaType } from '../../schemas';

export interface CreateSmsRequest extends CreateSmsSchemaType {
  id?: string;
  recipientName?: string | null;
  status?: TypeOfSMSEnumsSmsStatus;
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
    onSuccess: () => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'sms'],
      });
    },
  });
};
