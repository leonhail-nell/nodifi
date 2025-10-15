import { AbnBusinessDetailsKeyName, AbnTabItem } from '../constants';

export type Option = {
  id: string | number;
  value: string;
  text?: string;
};

export type KeyOfAbnBusinessDetailsKeyName = keyof typeof AbnBusinessDetailsKeyName;
export type TypeOfAbnBusinessDetailsKeyName = (typeof AbnBusinessDetailsKeyName)[KeyOfAbnBusinessDetailsKeyName];

export type KeyofAbnTabItem = keyof typeof AbnTabItem;
export type TypeofAbnTabItem = (typeof AbnTabItem)[KeyofAbnTabItem];
