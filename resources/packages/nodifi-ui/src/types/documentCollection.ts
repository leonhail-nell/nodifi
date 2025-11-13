import { ContainerProps } from '@mui/material';
import { TypeOfDocumentCollectionEnumsDocumentType } from '@nodifi/types';
import {
  DocumentCollectionEntityBankStatementsOptions,
  DocumentCollectionEntityIdentificationOptions,
  DocumentCollectionEntityIncomeOptions,
  DocumentCollectionIndividualBankStatementsOptions,
  DocumentCollectionIndividualIdentificationOptions,
  DocumentCollectionIndividualIncomeOptions,
} from '../constants';

export interface DocumentCollectionSendToOptionsType {
  id: string;
  name: string;
  phone?: string;
  email?: string;
  isExternal?: boolean;
  hasRequestsViaEmail?: boolean;
  hasRequestsViaPhone?: boolean;
  existingRequest: App.DocumentCollection.Data.Responses.ExistingRequestData | null;
}

export type DocumentCollectionStepper = Record<
  string,
  {
    title: string;
    containerSize: ContainerProps['maxWidth'];
    nextButtonText: string;
  }
>;

export type UploadedDocumentCollectionFile = {
  subjectType: 'entity' | 'individual';
  subjectId: string;
  subjectName: string;
  type: TypeOfDocumentCollectionEnumsDocumentType;
  name: string;
  state: 'success' | 'error' | 'uploading';
  file: File;
  error?: string;
};

export type UploadedDocumentCollectionDocument = {
  title: string;
  files: UploadedDocumentCollectionFile[];
};

export type UploadedDocumentCollectionSubject = {
  title: string;
  documents: UploadedDocumentCollectionDocument[];
};

export type TypeOfDocumentCollectionIndividualOptions =
  | (typeof DocumentCollectionIndividualIdentificationOptions)[number]
  | (typeof DocumentCollectionIndividualIncomeOptions)[number]
  | (typeof DocumentCollectionIndividualBankStatementsOptions)[number];

export type TypeOfDocumentCollectionEntityOptions =
  | (typeof DocumentCollectionEntityIdentificationOptions)[number]
  | (typeof DocumentCollectionEntityIncomeOptions)[number]
  | (typeof DocumentCollectionEntityBankStatementsOptions)[number];
