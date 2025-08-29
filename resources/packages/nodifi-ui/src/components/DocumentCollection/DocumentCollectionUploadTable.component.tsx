import { Stack, Table, TableContainer, Typography } from '@mui/material';
import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { useMemo } from 'react';
import { Control, UseFormSetValue } from 'react-hook-form';
import {
  DocumentCollectionEntityIdentificationOptions,
  DocumentCollectionEntityIncomeOptions,
  DocumentCollectionIndividualBankStatementsOptions,
  DocumentCollectionIndividualIdentificationOptions,
  DocumentCollectionIndividualIncomeOptions,
  DocumentCollectionType,
  DocumentCollectionTypeOptions,
  TypeOfDocumentCollectionType,
} from '../../constants';
import { DocumentCollectionUploadFormSchema } from '../../schemas';
import { DocumentCollectionUploadTableRow } from './DocumentCollectionUploadTableRow.component';

interface DocumentCollectionUploadTableProps {
  subject: App.DocumentCollection.Data.Responses.SubjectData;
  documentType: TypeOfDocumentCollectionType;
  control: Control<DocumentCollectionUploadFormSchema>;
  setValue: UseFormSetValue<DocumentCollectionUploadFormSchema>;
}

export const DocumentCollectionUploadTable = ({
  subject,
  documentType,
  control,
  setValue,
}: DocumentCollectionUploadTableProps) => {
  const documentTypes = useMemo(() => {
    if (documentType === DocumentCollectionType.identification) {
      return subject.isForBusiness
        ? DocumentCollectionEntityIdentificationOptions
        : DocumentCollectionIndividualIdentificationOptions;
    } else if (documentType === DocumentCollectionType.income) {
      return subject.isForBusiness ? DocumentCollectionEntityIncomeOptions : DocumentCollectionIndividualIncomeOptions;
    } else if (documentType === DocumentCollectionType.bankStatements) {
      return DocumentCollectionIndividualBankStatementsOptions;
    } else {
      return [DocumentCollectionEnumsDocumentType.Custom];
    }
  }, [documentType, subject.isForBusiness]);

  const requestedDocuments = useMemo(
    () =>
      documentTypes.reduce(
        (acc, type) => [...acc, ...subject.requestedDocuments.filter((doc) => doc.type === type)],
        [] as App.DocumentCollection.Data.Responses.RequestedDocument[]
      ),
    [subject, documentTypes]
  );

  if (!requestedDocuments.length) {
    return;
  }

  return (
    <Stack>
      <Typography variant="h3" mt={1}>
        {DocumentCollectionTypeOptions.find((o) => o.value === documentType)?.label ?? ''}
      </Typography>

      <TableContainer>
        <Table>
          {requestedDocuments.map((document, index) => (
            <DocumentCollectionUploadTableRow
              key={document.id}
              subject={subject}
              document={document}
              noBorderBottom={requestedDocuments.length === index + 1}
              control={control}
              setValue={setValue}
            />
          ))}
        </Table>
      </TableContainer>
    </Stack>
  );
};
