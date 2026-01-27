import { zodResolver } from '@hookform/resolvers/zod';
import { Controller, useForm } from 'react-hook-form';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { editConditionsSchema, EditConditionsSchemaType } from '../../../schemas';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';

export const EditConditionsDrawer = () => {
  const [, close, isOpen] = useModal(Modal.EditConditionsDrawer);
  const { control } = useForm<EditConditionsSchemaType>({
    resolver: zodResolver(editConditionsSchema),
    mode: 'onBlur',
    defaultValues: {
      approval: '',
      settlement: '',
    },
  });

  return (
    <BaseDrawer
      open={isOpen}
      title="Edit Conditions"
      onClose={close}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
      }}
      primaryAction={{
        text: 'Save',
        onClick: close,
      }}
      size={1230}
    >
      <LayoutGrid container height={'100%'} columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
        <FieldWrapper
          fieldId={'approval'}
          label={'Approval Conditions'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'approval'}
              render={({ field }) => (
                <TextEditorField
                  {...field}
                  id={'approval'}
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
          fieldId={'settlement'}
          label={'Settlement Conditions'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'settlement'}
              render={({ field }) => (
                <TextEditorField
                  {...field}
                  id={'settlement'}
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
