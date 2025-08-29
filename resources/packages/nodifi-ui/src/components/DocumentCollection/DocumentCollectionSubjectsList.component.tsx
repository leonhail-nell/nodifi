import { List, Stack, Typography } from '@mui/material';
import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { useCallback } from 'react';
import {
  DocumentCollectionEntityIdentificationOptions,
  DocumentCollectionEntityIncomeOptions,
  DocumentCollectionIndividualIdentificationOptions,
  DocumentCollectionIndividualIncomeOptions,
  DocumentCollectionType,
  DocumentCollectionTypeOptions,
} from '../../constants';
import { DocumentCollectionSubjectsListItem } from './DocumentCollectionSubjectsListItem.component';

interface DocumentCollectionSubjectsListProps {
  subjects: App.DocumentCollection.Data.Responses.SubjectData[];
  onClick: (type: string, subject: string) => void;
}

export const DocumentCollectionSubjectsList = ({ subjects, onClick }: DocumentCollectionSubjectsListProps) => {
  const availableDocumentTypes = useCallback((subject: App.DocumentCollection.Data.Responses.SubjectData) => {
    return DocumentCollectionTypeOptions.filter(
      (type) =>
        subject.requestedDocuments.filter((doc) => {
          if (type.value === DocumentCollectionType.identification) {
            return [
              ...(subject.isForBusiness
                ? DocumentCollectionEntityIdentificationOptions
                : DocumentCollectionIndividualIdentificationOptions),
            ].find((option) => option === doc.type);
          }
          if (type.value === DocumentCollectionType.income) {
            return [
              ...(subject.isForBusiness
                ? DocumentCollectionEntityIncomeOptions
                : DocumentCollectionIndividualIncomeOptions),
            ].find((option) => option === doc.type);
          }
          return DocumentCollectionEnumsDocumentType.Custom === doc.type;
        }).length
    );
  }, []);

  return (
    <Stack spacing={2}>
      {subjects.map((subject) => (
        <Stack spacing={2} key={subject.id}>
          <Typography variant="h4">{subject.name}</Typography>
          <List>
            {availableDocumentTypes(subject).map((option, index) => (
              <DocumentCollectionSubjectsListItem
                key={`${subject.id}-${option.value}`}
                onClick={() => onClick(option.value, subject.id)}
                subject={subject}
                documentType={option.value}
                noBorderBottom={index === availableDocumentTypes(subject).length - 1}
              />
            ))}
          </List>
        </Stack>
      ))}
    </Stack>
  );
};
