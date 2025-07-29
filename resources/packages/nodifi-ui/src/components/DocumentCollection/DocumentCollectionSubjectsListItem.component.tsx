import { ChevronRightOutlined } from '@mui/icons-material';
import { ListItem, ListItemButton, ListItemText, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';

interface DocumentCollectionSubjectsListItemProps {
  label: string;
  subject: App.DocumentCollection.Data.Responses.SubjectData;
  onClick: (type: string, subject: string) => void;
  options: string[];
  disabled?: boolean;
}

export const DocumentCollectionSubjectsListItem = ({
  label,
  subject,
  onClick,
  options,
  disabled,
}: DocumentCollectionSubjectsListItemProps) => {
  const getDocumentCount = useCallback((count: number) => {
    if (count < 1) {
      return '';
    }
    return count === 1 ? `${count} document` : `${count} documents`;
  }, []);

  return (
    <ListItem disablePadding divider>
      <ListItemButton onClick={() => onClick('identification', subject.id)} dense disabled={disabled}>
        <ListItemText>
          <Stack direction={'row'} spacing={1} alignItems={'start'} justifyContent={'space-between'}>
            <Typography flexGrow={1}>{label}</Typography>
            <Typography sx={{ color: (theme) => theme.palette.text.secondary }} noWrap>
              {getDocumentCount(
                subject.requestedDocuments.filter((doc) => options.find((option) => option === doc.type)).length
              )}
            </Typography>
            <ChevronRightOutlined />
          </Stack>
        </ListItemText>
      </ListItemButton>
    </ListItem>
  );
};
