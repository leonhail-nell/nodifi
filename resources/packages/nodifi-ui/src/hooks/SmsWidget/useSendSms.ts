import { clientApi } from '@nodifi/client-api';
import { SMSEnumsSmsStatus, TypeOfSMSEnumsSmsStatus } from '@nodifi/types';
import { QueryClient, useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateSmsSchemaType } from '../../schemas';

export interface CreateSmsRequest extends CreateSmsSchemaType {
  id?: string;
  recipientName?: string | null;
  status?: TypeOfSMSEnumsSmsStatus;
  smsSender: string;
}

export const pushNewOptimisticSms = (
  queryClient: QueryClient,
  rowsPerPage: number,
  newSms: CreateSmsRequest,
  application?: string
): App.SMS.Data.Responses.SmsListData | undefined => {
  const previousSmsList: App.SMS.Data.Responses.SmsListData | undefined = queryClient.getQueryData([
    'applications',
    application,
    'sms',
    rowsPerPage,
    1,
  ]);

  if (!previousSmsList) {
    return;
  }

  const latestSms = previousSmsList.messages.data[0];
  const hasExistingSmsData = latestSms?.to === newSms.recipientName || latestSms?.to === newSms.mobileNumber;

  return queryClient.setQueryData(
    ['applications', application, 'sms', rowsPerPage, 1],
    (oldData?: App.SMS.Data.Responses.SmsListData) => {
      return {
        ...(oldData ?? previousSmsList),
        messages: {
          ...(oldData?.messages ?? previousSmsList.messages),
          data: hasExistingSmsData
            ? [createSmsData(newSms, latestSms), ...(oldData?.messages?.data.splice(1) ?? [])]
            : [createSmsData(newSms), ...(oldData?.messages?.data ?? [])],
        },
      };
    }
  );
};

export const updatePendingSms = (
  queryClient: QueryClient,
  rowsPerPage: number,
  newSms: CreateSmsRequest,
  previousSmsList?: App.SMS.Data.Responses.SmsListData,
  application?: string
): App.SMS.Data.Responses.SmsListData | undefined => {
  if (!previousSmsList) {
    return;
  }

  const latestSms = previousSmsList.messages.data.shift();

  return queryClient.setQueryData(
    ['applications', application, 'sms', rowsPerPage, 1],
    (oldData?: App.SMS.Data.Responses.SmsListData) => {
      latestSms?.messages.shift();

      return {
        ...(oldData ?? previousSmsList),
        messages: {
          ...(oldData?.messages ?? previousSmsList.messages),
          data: [createSmsData(newSms, latestSms), ...(previousSmsList?.messages?.data ?? [])],
        },
      };
    }
  );
};

export const createSmsData = (
  newSms: CreateSmsRequest,
  existingSms?: App.SMS.Data.Responses.SmsData
): App.SMS.Data.Responses.SmsData => {
  return {
    messages: [
      {
        id: newSms.id ?? 'pending',
        message: newSms.message,
        status: newSms.status ?? SMSEnumsSmsStatus.Sending,
        deliveredAt: new Date().toJSON(),
      },
      ...(existingSms?.messages ?? []),
    ],
    to: existingSms?.to ?? newSms.recipientName ?? newSms.mobileNumber,
    smsSender: existingSms?.smsSender ?? newSms.smsSender,
  };
};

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
      await queryClient.cancelQueries({ queryKey: ['applications', application, 'sms', rowsPerPage] });

      const previousSmsList = pushNewOptimisticSms(queryClient, rowsPerPage, newSms, application);
      return previousSmsList;
    },
    onError: (_, newSms, previousSmsList) => {
      updatePendingSms(
        queryClient,
        rowsPerPage,
        { ...newSms, status: SMSEnumsSmsStatus.FailedToSend },
        previousSmsList,
        application
      );
    },
    onSuccess: () => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'sms'],
      });
    },
  });
};
