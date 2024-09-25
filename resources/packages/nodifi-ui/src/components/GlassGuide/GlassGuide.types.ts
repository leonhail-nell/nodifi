export interface GlassGuideProps {
  onSelected?: (vehicle?: App.Data.GlassGuide.AutoDetailsSpecificationData | null) => void;
  onChangeKilometers?: (kilometers: number) => void;
}
