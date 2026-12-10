public function up(): void
{
Schema::create('employees', function (Blueprint $table) {
$table->id();
$table->string('nik', 20)->unique();
$table->string('nama', 100);
$table->string('jabatan', 100);
$table->unsignedBigInteger('gaji_pokok');
$table->timestamps();
});
}