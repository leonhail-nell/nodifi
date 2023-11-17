import { LoadingStatus } from '@/constants';

export type KeyOfTypeOfLoadingStatus = keyof typeof LoadingStatus;
export type TypeOfLoadingStatus = (typeof LoadingStatus)[KeyOfTypeOfLoadingStatus];
