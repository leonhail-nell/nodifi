import { LoadingButton } from '@mui/lab';
import { Stack, Typography } from '@mui/material';
import { CrmEnumsScratchpadEntityType, TypeOfCrmEnumsScratchpadEntityType } from '@nodifi/types';
import { isAxiosError } from 'axios';
import debounce from 'lodash/debounce';
import { useCallback, useEffect, useMemo, useRef } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { useConvertScratchpadToNote, useGetScratchpad, useNotifications, useUpdateScratchpad } from '../../..';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';

interface ScratchContentFormData {
  content: string;
}

interface ScratchContentProps {
  entityId: string;
  entityType: TypeOfCrmEnumsScratchpadEntityType;
}

export const ScratchContent = ({ entityId, entityType }: ScratchContentProps) => {
  const { addNotification } = useNotifications();
  const { application } = useParams();

  const { mutate: updateScratchpad } = useUpdateScratchpad();
  const { mutate: convertToNote, isPending: isConverting } = useConvertScratchpadToNote(application);
  const { data: scratchPadData, isLoading } = useGetScratchpad({
    entityType,
    entityId,
  });

  const { control, watch, setValue } = useForm<ScratchContentFormData>({
    values: {
      content: scratchPadData?.content || '',
    },
    resetOptions: {
      keepDirtyValues: true,
    },
  });

  const lastSavedContent = useRef<string | null>(null);

  const debouncedSave = useMemo(
    () =>
      debounce((data: ScratchContentFormData) => {
        // Initialise ref with server data on first call to prevent saving unchanged content
        if (lastSavedContent.current === null) {
          lastSavedContent.current = scratchPadData?.content || '';
        }

        if (data.content === lastSavedContent.current || isConverting) {
          return;
        }

        updateScratchpad(
          { entityType, entityId, content: data.content },
          {
            onSuccess: () => {
              lastSavedContent.current = data.content;
            },
            onError: (error) => {
              addNotification({
                title:
                  isAxiosError<{ message: string }>(error) && error.response?.data?.message
                    ? error.response.data.message
                    : 'Failed to save scratchpad',
                severity: 'error',
              });
            },
          }
        );
      }, 500),
    [isConverting, updateScratchpad, entityType, entityId, scratchPadData?.content, addNotification]
  );

  const showSaveButton = useMemo(() => entityType !== CrmEnumsScratchpadEntityType.Collections, [entityType]);

  const handleSaveToNotes = useCallback(() => {
    convertToNote(
      { entityType, entityId },
      {
        onSuccess: () => {
          lastSavedContent.current = '';
          setValue('content', '');
          addNotification({ title: 'Scratchpad saved to notes successfully', severity: 'success' });
        },
      }
    );
  }, [convertToNote, entityType, entityId, setValue, addNotification]);

  useEffect(() => {
    const subscription = watch((data) => {
      if (data.content !== undefined) {
        debouncedSave({ content: data.content });
      }
    });

    return () => subscription.unsubscribe();
  }, [watch, debouncedSave]);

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
            isLoading={isLoading}
            ref={ref}
            editable={true}
            onChange={onChange}
            onBlur={onBlur}
            sx={{
              flex: 1,
              display: 'flex',
              flexDirection: 'column',
              overflowX: 'hidden',
              minWidth: 0,
              mb: showSaveButton ? 1.25 : 0,
            }}
          />
        )}
      />

      {showSaveButton && (
        <LoadingButton variant={'light'} color={'success'} fullWidth onClick={handleSaveToNotes} loading={isConverting}>
          Save To Notes
        </LoadingButton>
      )}
    </Stack>
  );
};
