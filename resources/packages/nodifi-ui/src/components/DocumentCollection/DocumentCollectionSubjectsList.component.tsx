import { List, Stack, Typography } from '@mui/material';
import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import {
  DocumentCollectionSubjectsIdentificationOptions,
  DocumentCollectionSubjectsIncomeOptions,
  DocumentCollectionSubjectsListItem,
  DocumentCollectionType,
  DocumentCollectionTypeOptions,
} from '@nodifi/ui';

interface DocumentCollectionSubjectsListProps {
  subjects: App.DocumentCollection.Data.Responses.SubjectData[];
  onClick: (type: string, subject: string) => void;
}

export const DocumentCollectionSubjectsList = ({ subjects, onClick }: DocumentCollectionSubjectsListProps) => {
  return (
    <Stack spacing={2}>
      {subjects.map((subject) => (
        <Stack spacing={2} key={subject.id}>
          <Typography variant="h4">{subject.name}</Typography>
          <List>
            <DocumentCollectionSubjectsListItem
              label={
                DocumentCollectionTypeOptions.find((option) => option.value === DocumentCollectionType.identification)
                  ?.label ?? ''
              }
              onClick={() => onClick(DocumentCollectionType.identification, subject.id)}
              subject={subject}
              options={[...DocumentCollectionSubjectsIdentificationOptions]}
              disabled={
                !subject.requestedDocuments.filter((doc) =>
                  DocumentCollectionSubjectsIdentificationOptions.find((option) => option === doc.type)
                ).length
              }
            />
            <DocumentCollectionSubjectsListItem
              label={
                DocumentCollectionTypeOptions.find((option) => option.value === DocumentCollectionType.income)?.label ??
                ''
              }
              onClick={() => onClick(DocumentCollectionType.income, subject.id)}
              subject={subject}
              options={[...DocumentCollectionSubjectsIncomeOptions]}
              disabled={
                !subject.requestedDocuments.filter((doc) =>
                  DocumentCollectionSubjectsIncomeOptions.find((option) => option === doc.type)
                ).length
              }
            />
            <DocumentCollectionSubjectsListItem
              label={
                DocumentCollectionTypeOptions.find((option) => option.value === DocumentCollectionType.custom)?.label ??
                ''
              }
              onClick={() => onClick(DocumentCollectionType.custom, subject.id)}
              subject={subject}
              options={[DocumentCollectionEnumsDocumentType.Custom]}
              disabled={
                !subject.requestedDocuments.filter((doc) =>
                  [DocumentCollectionEnumsDocumentType.Custom].find((option) => option === doc.type)
                ).length
              }
            />
          </List>
        </Stack>
      ))}
    </Stack>
  );
};
