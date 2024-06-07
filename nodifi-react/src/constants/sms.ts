import { SMSEnumsSmsStatus } from '@/types/enums';

export const SmsStatusText = {
  [SMSEnumsSmsStatus.Sending]: 'Sending',
  [SMSEnumsSmsStatus.FailedToSend]: 'Failed To Send',
  [SMSEnumsSmsStatus.WrongNumber]: 'Wrong Number',
  [SMSEnumsSmsStatus.Delivered]: 'Delivered',
};
