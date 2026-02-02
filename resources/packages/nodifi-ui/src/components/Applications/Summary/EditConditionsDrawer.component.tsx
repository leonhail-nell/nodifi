import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { editConditionsSchema, EditConditionsSchemaType } from '../../../schemas';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';

interface EditConditionsDrawerProps {
  approvalConditions: string | null;
  settlementConditions: string | null;
  onSave: (data: EditConditionsSchemaType) => void;
  isSaving?: boolean;
}

export const EditConditionsDrawer = ({
  approvalConditions,
  settlementConditions,
  onSave,
  isSaving,
}: EditConditionsDrawerProps) => {
  const [, close, isOpen] = useModal(Modal.EditConditionsDrawer);
  const { control, handleSubmit, reset } = useForm<EditConditionsSchemaType>({
    resolver: zodResolver(editConditionsSchema),
    mode: 'onBlur',
    defaultValues: {
      approvalConditions: null,
      settlementConditions: null,
    },
    values: {
      approvalConditions: approvalConditions,
      settlementConditions: settlementConditions,
    },
  });

  const handleClose = useCallback(() => {
    close();
    reset({
      approvalConditions: approvalConditions,
      settlementConditions: settlementConditions,
    });
  }, [close, reset, approvalConditions, settlementConditions]);

  return (
    <BaseDrawer
      open={isOpen}
      title="Edit Conditions"
      onClose={handleClose}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
      }}
      primaryAction={{
        text: 'Save',
        onClick: handleSubmit(onSave),
        buttonProps: { loading: isSaving },
      }}
      size={1230}
    >
      <LayoutGrid container height={'100%'} columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
        <FieldWrapper
          fieldId={'approvalConditions'}
          label={'Approval Conditions'}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'approvalConditions'}
              render={({ field: { value, ...field } }) => (
                <TextEditorField
                  {...field}
                  value={value}
                  id={id}
                  error={error}
                  editable={true}
                  sx={(theme) => ({
                    minHeight: theme.spacing(90),
                  })}
                />
              )}
            />
          )}
        />
        <FieldWrapper
          fieldId={'settlementConditions'}
          label={'Settlement Conditions'}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'settlementConditions'}
              render={({ field: { value, ...field } }) => (
                <TextEditorField
                  {...field}
                  value={value}
                  id={id}
                  error={error}
                  editable={true}
                  sx={(theme) => ({
                    minHeight: theme.spacing(90),
                  })}
                />
              )}
            />
          )}
        />
      </LayoutGrid>
    </BaseDrawer>
  );
};
