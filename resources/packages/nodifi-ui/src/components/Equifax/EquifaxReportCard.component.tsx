import { EquifaxReportIconMap } from '../../constants';
import { NavigationCard, NavigationCardProps } from '../Cards/NavigationCard.component';

interface EquifaxReportCardProps extends Omit<NavigationCardProps, 'title' | 'onClick'> {
  product: App.Equifax.Data.ProductData;
  onClick?: (product: App.Equifax.Data.ProductData) => void;
}

export const EquifaxReportCard = ({ product, onClick, ...rest }: EquifaxReportCardProps) => {
  return (
    <NavigationCard
      data-testid={`equifax-report-card-${product.title}`}
      key={product.title}
      title={product.title}
      icon={EquifaxReportIconMap[product.title]}
      description={product.description}
      chip={{
        label: product.price?.currency,
      }}
      type={'vertical'}
      onClick={() => onClick?.(product)}
      disabled={!onClick}
      sx={{
        height: '100%',
      }}
      {...rest}
    />
  );
};
