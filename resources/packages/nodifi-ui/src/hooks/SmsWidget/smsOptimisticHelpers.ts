import { SMSEnumsSmsStatus, TypeOfSMSEnumsSmsStatus } from '@nodifi/types';
import { QueryClient } from '@tanstack/react-query';

export interface SmsOptimisticPayload {
  message: string;
  mobileNumber?: string;
  recipientName?: string | null;
  smsSender: string;
}

interface SmsDataPayload extends SmsOptimisticPayload {
  id?: string;
  status?: TypeOfSMSEnumsSmsStatus;
}

const createSmsData = (
  newSms: SmsDataPayload,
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
    to: existingSms?.to ?? newSms.recipientName ?? newSms.mobileNumber ?? '',
    smsSender: existingSms?.smsSender ?? newSms.smsSender,
  };
};

export const pushNewOptimisticSms = (
  queryClient: QueryClient,
  queryKey: readonly unknown[],
  newSms: SmsOptimisticPayload
): App.SMS.Data.Responses.SmsListData | undefined => {
  const previousSmsList: App.SMS.Data.Responses.SmsListData | undefined = queryClient.getQueryData(queryKey);

  if (!previousSmsList) {
    return;
  }

  const latestSms = previousSmsList.messages.data[0];
  const hasExistingSmsData = latestSms?.to === newSms.recipientName || latestSms?.to === newSms.mobileNumber;

  queryClient.setQueryData<App.SMS.Data.Responses.SmsListData>(queryKey, (oldData) => {
    return {
      ...(oldData ?? previousSmsList),
      messages: {
        ...(oldData?.messages ?? previousSmsList.messages),
        data: hasExistingSmsData
          ? [createSmsData(newSms, latestSms), ...(oldData?.messages?.data.slice(1) ?? [])]
          : [createSmsData(newSms), ...(oldData?.messages?.data ?? [])],
      },
    };
  });

  return previousSmsList;
};

export const updatePendingSms = (
  queryClient: QueryClient,
  queryKey: readonly unknown[],
  newSms: SmsOptimisticPayload & { status: TypeOfSMSEnumsSmsStatus },
  previousSmsList?: App.SMS.Data.Responses.SmsListData
): void => {
  if (!previousSmsList) {
    return;
  }

  const latestSms = previousSmsList.messages.data[0];
  const remainingData = previousSmsList.messages.data.slice(1);

  queryClient.setQueryData<App.SMS.Data.Responses.SmsListData>(queryKey, (oldData) => {
    const existingSms = latestSms ? { ...latestSms, messages: latestSms.messages.slice(1) } : undefined;

    return {
      ...(oldData ?? previousSmsList),
      messages: {
        ...(oldData?.messages ?? previousSmsList.messages),
        data: [createSmsData(newSms, existingSms), ...remainingData],
      },
    };
  });
};
