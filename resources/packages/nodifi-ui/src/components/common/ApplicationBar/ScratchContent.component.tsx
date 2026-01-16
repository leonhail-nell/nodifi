import { Button, Stack, Typography } from '@mui/material';
import { Controller, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { useGetScratchpad } from '../../..';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';

interface ScratchContentFormData {
  content: string;
}

interface ScratchContentProps {
  showSaveButton?: boolean;
}

export const ScratchContent = ({ showSaveButton = false }: ScratchContentProps) => {
  const { application, group: collection, individual, organisation } = useParams();
  const { data: scratchPadData } = useGetScratchpad({
    application,
    collection,
    individual,
    organisation,
  });

  const { control } = useForm<ScratchContentFormData>({
    defaultValues: {
      content: scratchPadData?.content || '',
    },
  });

  const handleSaveToNotes = () => {
    console.log('Save to notes clicked');
  };

  return (
    <Stack
      sx={{
        height: '100%',
        display: 'flex',
        flexDirection: 'column',
        overflowY: 'auto',
        overflowX: 'hidden',
      }}
    >
      <Typography variant={'h6'} sx={{ flexShrink: 0 }}>
        Scratchpad
      </Typography>

      <Controller
        control={control}
        name={'content'}
        render={({ field: { onChange, onBlur, ref, ...field } }) => (
          <TextEditorField
            {...field}
            isScratchPad
            ref={ref}
            editable={true}
            onChange={onChange}
            onBlur={onBlur}
            sx={{
              flex: 1,
              maxHeight: '80%',
              display: 'flex',
              flexDirection: 'column',
              overflowX: 'hidden',
              mb: showSaveButton ? 1.25 : 0,
            }}
          />
        )}
      />

      {showSaveButton && (
        <Button variant={'light'} color={'success'} fullWidth onClick={handleSaveToNotes}>
          Save To Notes
        </Button>
      )}
    </Stack>
  );
};
