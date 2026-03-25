import argparse
import csv
import json
from pathlib import Path


def convert_csv_to_json(input_csv: Path, output_json: Path, indent: int = 2) -> int:
	if not input_csv.exists():
		raise FileNotFoundError(f"File CSV tidak ditemukan: {input_csv}")

	with input_csv.open("r", encoding="utf-8-sig", newline="") as csv_file:
		reader = csv.DictReader(csv_file)
		rows = list(reader)

	output_json.parent.mkdir(parents=True, exist_ok=True)
	with output_json.open("w", encoding="utf-8") as json_file:
		json.dump(rows, json_file, ensure_ascii=False, indent=indent)

	return len(rows)


def main() -> None:
	base_dir = Path(__file__).resolve().parent

	parser = argparse.ArgumentParser(description="Convert file CSV ke JSON")
	parser.add_argument(
		"--input",
		type=Path,
		default=base_dir / "raw" / "indonesian2sql.csv",
		help="Path file CSV input",
	)
	parser.add_argument(
		"--output",
		type=Path,
		default=base_dir / "indonesian2sql.json",
		help="Path file JSON output",
	)
	parser.add_argument(
		"--indent",
		type=int,
		default=2,
		help="Jumlah spasi indentasi JSON",
	)

	args = parser.parse_args()

	row_count = convert_csv_to_json(args.input, args.output, indent=args.indent)
	print(f"Berhasil convert {row_count} baris ke: {args.output}")


if __name__ == "__main__":
	main()
