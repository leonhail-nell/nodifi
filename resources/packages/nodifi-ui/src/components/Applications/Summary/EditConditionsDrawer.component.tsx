import { useCallback } from 'react';
import { Control, Controller } from 'react-hook-form';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { EditOpportunitySummarySchemaType } from '../../../schemas';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';

interface EditConditionsDrawerProps {
  control: Control<EditOpportunitySummarySchemaType>;
  onReset: () => void;
  onSave: () => void;
  isSaving?: boolean;
}

export const EditConditionsDrawer = ({ onSave, control, onReset, isSaving }: EditConditionsDrawerProps) => {
  const [, close, isOpen] = useModal(Modal.EditConditionsDrawer);

  const handleClose = useCallback(() => {
    close();
    onReset();
  }, [close, onReset]);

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
        onClick: onSave,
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
