import { TypeOfEnumsApplicationsProductType } from '@nodifi/types';

import { BaseDialog, BaseDialogProps } from '../common/BaseDialog/BaseDialog.component';
import { UnableToSetLenderContent } from './UnableToSetLenderContent.component';

export interface UnableToSetLenderDialogProps extends BaseDialogProps {
  title: string;
  productType: TypeOfEnumsApplicationsProductType;
  onClose: () => void;
}

export const UnableToSetLenderDialog = ({ title, productType, onClose, ...rest }: UnableToSetLenderDialogProps) => {
  return (
    <BaseDialog
      onClose={onClose}
      title={title}
      secondaryAction={{
        text: 'Close',
        onClick: onClose,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      {...rest}
    >
      <UnableToSetLenderContent productType={productType} />
    </BaseDialog>
  );
};
