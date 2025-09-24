import Delete from '@mui/icons-material/Delete';
import { Chip, IconButton, Stack, Tooltip, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { BankStatementRequestRowSchemaType } from '../../../schemas';

interface BankStatementRowProps {
  newRow?: BankStatementRequestRowSchemaType;
  onRemove: () => void;
}

export const BankStatementRow = ({ newRow, onRemove }: BankStatementRowProps) => {
  const subjectNames = useMemo(
    () =>
      Object.values(newRow?.subjects ?? {})
        .map((subject) => subject.name)
        .join(', '),
    [newRow?.subjects]
  );

  const handleRemoveButtonClick = useCallback(() => {
    onRemove();
  }, [onRemove]);

  const toolTipText = useMemo(() => (newRow ? 'Remove new request' : 'Revoke existing request'), [newRow]);

  const showRevoke = useMemo(() => newRow && !newRow.isCompleted, [newRow]);

  const activeChip = useMemo(() => {
    switch (true) {
      case newRow?.isCompleted === true:
        return <Chip label={'Complete'} color={'success'} variant={'light'} size={'small'} />;
      case newRow?.isCompleted === false:
        return <Chip label={'Pending'} color={'info'} variant={'light'} size={'small'} />;
      default:
        return null;
    }
  }, [newRow]);

  return (
    <Stack spacing={3} direction={'row'} alignItems={'center'} padding={1}>
      <Typography flex={3} variant={'body2'}>
        {subjectNames}
      </Typography>
      <Typography color={'textSecondary'} textAlign={'right'}>
        {newRow?.statementPeriod} Days
      </Typography>
      <Stack alignItems={'center'} minWidth={65}>
        {activeChip}
      </Stack>
      <Stack alignItems={'center'} minWidth={56} justifyContent={'center'}>
        {showRevoke && (
          <Tooltip title={toolTipText}>
            <IconButton
              sx={{
                backgroundColor: 'error.lighter',
                color: 'error.main',
                borderRadius: 1,
              }}
              onClick={handleRemoveButtonClick}
            >
              <Delete />
            </IconButton>
          </Tooltip>
        )}
      </Stack>
    </Stack>
  );
};
